"""Synthetic, reproducible seven-day inventory simulation and holdout evaluation."""
from pathlib import Path
import json
import joblib
import numpy as np
import pandas as pd
from sklearn.ensemble import RandomForestClassifier
from sklearn.linear_model import LogisticRegression
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import confusion_matrix, precision_score, recall_score, f1_score, accuracy_score
from sklearn.model_selection import train_test_split
import sklearn

ROOT = Path(__file__).resolve().parent
FEATURES = ['stock', 'ventes_moyennes', 'delai_reappro', 'commandes_en_cours', 'promotion']
SEED = 42

def simulate(n=5000):
    rng = np.random.default_rng(SEED)
    stock = rng.integers(0, 100, n)
    demand = rng.gamma(2.2, 2.8, n).clip(0, 25)
    delay = rng.integers(1, 15, n)
    inbound = rng.choice([0, 10, 20, 40, 80], size=n)
    promo = rng.binomial(1, .3, n)
    # Future demand is stochastic, not a feature.  Prior mean + promotion + noise.
    balance = stock.copy()
    risk = (balance == 0)
    for day in range(1, 8):
        balance += np.where(delay == day, inbound, 0)
        future_demand = rng.poisson(demand * (1 + .35 * promo) * rng.lognormal(0, .18, n))
        balance -= future_demand
        risk |= balance <= 0
    return pd.DataFrame(dict(stock=stock, ventes_moyennes=demand.round(3),
                             delai_reappro=delay, commandes_en_cours=inbound,
                             promotion=promo, rupture=risk.astype(int)))

def scores(y, pred):
    tn, fp, fn, tp = confusion_matrix(y, pred, labels=[0,1]).ravel()
    return dict(accuracy=accuracy_score(y,pred), precision=precision_score(y,pred,zero_division=0),
                recall=recall_score(y,pred,zero_division=0), f1=f1_score(y,pred,zero_division=0),
                confusion_matrix=[[int(tn),int(fp)],[int(fn),int(tp)]], false_positive=int(fp),false_negative=int(fn))

def main():
    df=simulate()
    train, untouched=train_test_split(df,test_size=.2,random_state=SEED,stratify=df.rupture)
    fit, val=train_test_split(train,test_size=.25,random_state=SEED,stratify=train.rupture)
    models = {'random_forest': RandomForestClassifier(n_estimators=160,max_depth=9,min_samples_leaf=8,random_state=SEED,n_jobs=2),
              'logistic_regression': make_pipeline(StandardScaler(),LogisticRegression(max_iter=1000,random_state=SEED))}
    validation={}
    for name, model in models.items():
        model.fit(fit[FEATURES],fit.rupture)
        validation[name]=scores(val.rupture,model.predict(val[FEATURES]))
    selected=max(validation,key=lambda n:validation[n]['f1'])
    model=models[selected]
    model.fit(train[FEATURES],train.rupture)
    # Baseline uses the current stock threshold only, as requested by the assessment.
    baseline=(untouched.stock < 20).astype(int)
    pred=model.predict(untouched[FEATURES])
    result=dict(dataset='synthetic; not real BIHELIA sales',seed=SEED,n=len(df),
                counts={str(k):int(v) for k,v in df.rupture.value_counts().sort_index().items()},
                train=len(train),validation=len(val),fit=len(fit),test=len(untouched),selected=selected,
                threshold=.5,validation_metrics=validation,test_metrics=scores(untouched.rupture,pred),
                baseline_rule='stock < 20',baseline_metrics=scores(untouched.rupture,baseline),
                sklearn_version=sklearn.__version__)
    target=ROOT/'artifacts';target.mkdir(exist_ok=True)
    df.to_csv(target/'stock_synthetic.csv',index=False)
    untouched.assign(prediction=pred,baseline=baseline).to_csv(target/'stock_holdout_predictions.csv',index=False)
    joblib.dump({'model':model,'features':FEATURES,'sklearn_version':sklearn.__version__},target/'stock_model.joblib')
    (target/'stock_metrics.json').write_text(json.dumps(result,indent=2),encoding='utf-8')
    print(json.dumps(result,indent=2))
if __name__=='__main__': main()
