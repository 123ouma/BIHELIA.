import os
import hmac
from pathlib import Path
from functools import lru_cache
import joblib
import pandas as pd
import sklearn
from fastapi import FastAPI, Header, HTTPException, Depends
from pydantic import BaseModel, Field
from text_sql import ask
from train_stock import FEATURES

app=FastAPI(title='BIHELIA — IA Evaluation 2')

def auth(x_bihelia_token: str = Header(default='')):
    token=os.getenv('BIHELIA_AI_TOKEN','')
    if len(token)<32 or not hmac.compare_digest(token,x_bihelia_token):
        raise HTTPException(status_code=401,detail='Accès refusé')

class StockInput(BaseModel):
    stock: int=Field(ge=0,le=1000000)
    ventes_moyennes: float=Field(ge=0,le=1000000)
    delai_reappro: int=Field(ge=1,le=365)
    commandes_en_cours: int=Field(ge=0,le=1000000)
    promotion: int=Field(ge=0,le=1)

class Question(BaseModel):
    question: str=Field(min_length=1,max_length=350)

@lru_cache
def model():
    artifact=joblib.load(Path(__file__).parent/'artifacts/stock_model.joblib')
    if artifact['sklearn_version']!=sklearn.__version__: raise RuntimeError('Réentraîner le modèle avec cette version sklearn.')
    return artifact['model']

@app.get('/health')
def health(): return {'status':'ok'}

@app.post('/predict', dependencies=[Depends(auth)])
def predict(data:StockInput):
    features=pd.DataFrame([data.model_dump()],columns=FEATURES)
    classifier=model()
    proba=float(classifier.predict_proba(features)[0,1])
    return {'risk':int(classifier.predict(features)[0]),'probability':round(proba,4),
            'source':'synthetic simulation; estimated risk', 'out_of_training_range': (
                data.stock>99 or data.ventes_moyennes>25 or data.delai_reappro>14 or data.commandes_en_cours>80)}

@app.post('/ask', dependencies=[Depends(auth)])
def query(data:Question):
    try:
        return ask(data.question)
    except ValueError as e:
        raise HTTPException(status_code=400,detail=str(e)) from e
    except Exception as e:
        raise HTTPException(status_code=503,detail='Service LLM ou base de lecture indisponible.') from e
