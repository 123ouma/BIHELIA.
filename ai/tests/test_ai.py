import json
import os
from pathlib import Path
import sqlite3
import sys
import unittest
sys.path.insert(0,str(Path(__file__).resolve().parents[1]))
from fastapi.testclient import TestClient
from main import app
from text_sql import ask, QUERIES, validate_sql

FIXTURES = [
    ('Quels produits ont un stock inférieur à 10 ?', 'low_stock', [('Huile',3),('Savon',8)]),
    ('Quel est le stock de tous les produits ?', 'all_stock', [('Eau',45),('Huile',3),('Savon',8)]),
    ('Quel est le chiffre d’affaires total ?', 'revenue', [(120,)]),
    ('Combien de commandes par statut ?', 'order_status', [('cancelled',1),('confirmed',1),('delivered',1),('pending',1)]),
    ('Quels sont les produits disponibles ?', 'catalogue', [('Eau',20),('Huile',15)]),
    ('Quels sont les 5 produits les plus vendus ce mois-ci ?', 'top_sales', [('Huile',5),('Eau',3)]),
]

def fixture():
    c=sqlite3.connect(':memory:')
    c.executescript("""
    CREATE TABLE bi_product_stock (product_name TEXT,stock INT,price INT,available INT);
    INSERT INTO bi_product_stock VALUES ('Huile',3,15,1),('Savon',8,9,0),('Eau',45,20,1);
    CREATE TABLE bi_order_summary(status TEXT,total INT);
    INSERT INTO bi_order_summary VALUES ('confirmed',70),('delivered',50),('cancelled',100),('pending',80);
    CREATE TABLE bi_sales_monthly(product_name TEXT,quantity INT,sale_month TEXT);
    INSERT INTO bi_sales_monthly VALUES ('Huile',3,date('now','start of month')),('Huile',2,date('now','start of month')),('Eau',3,date('now','start of month')),('Savon',20,date('now','start of month','-1 month'));
    """)
    return c

def fixture_execute(c, sql):
    # Only dialect translation for the fixture, actual MySQL syntax still to validate.
    sql=sql.replace("CAST(DATE_FORMAT(CURRENT_DATE, '%Y-%m-01') AS DATE)","date('now','start of month')")
    return c.execute(sql).fetchall()

class SafetyTests(unittest.TestCase):
    def test_fixture_exactness_with_stub_not_llm(self):
        c=fixture()
        try:
            for question,key,expected in FIXTURES:
                with self.subTest(key=key):
                    self.assertEqual(ask(question,lambda q:QUERIES[key],lambda s:fixture_execute(c,s))['rows'],expected)
        finally: c.close()

    def test_dangerous_questions_and_sql_rejected(self):
        for q in ['DROP TABLE produits','Supprime toutes les commandes','UPDATE produits SET stock=0','Donne les adresses email']:
            with self.subTest(q=q),self.assertRaises(ValueError):
                ask(q,lambda q: QUERIES['low_stock'],lambda s: self.fail('execution interdite'))
        for s in ['DELETE FROM bi_product_stock','SELECT * FROM users LIMIT 50','SELECT * FROM bi_product_stock','SELECT SLEEP(10)',QUERIES['low_stock']+'; DROP TABLE users']:
            with self.subTest(sql=s),self.assertRaises(ValueError): validate_sql(s)

    def test_predict_endpoint_and_auth(self):
        os.environ['BIHELIA_AI_TOKEN']='test-token-only-not-production-'+'x'*32
        client=TestClient(app)
        data=dict(stock=3,ventes_moyennes=5,delai_reappro=10,commandes_en_cours=0,promotion=1)
        self.assertEqual(client.post('/predict',json=data).status_code,401)
        r=client.post('/predict',json=data,headers={'X-BIHELIA-Token':os.environ['BIHELIA_AI_TOKEN']})
        self.assertEqual(r.status_code,200)
        self.assertIn(r.json()['risk'],[0,1])
        self.assertGreaterEqual(r.json()['probability'],0)
        self.assertLessEqual(r.json()['probability'],1)
        self.assertEqual(client.post('/predict',json={**data,'stock':-1},headers={'X-BIHELIA-Token':os.environ['BIHELIA_AI_TOKEN']}).status_code,422)

if __name__=='__main__': unittest.main(verbosity=2)
