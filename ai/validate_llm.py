"""Run after starting Ollama; real LLM selection + syntax/semantics/exactness on fixture.
This script uses SQLite fixtures only; MySQL integration must be verified separately."""
import json
from pathlib import Path
from tests.test_ai import FIXTURES, fixture, fixture_execute
from text_sql import ask, llm_sql

def main():
    rows=[]
    conn=fixture()
    for q,key,expected in FIXTURES:
        record={'question':q,'expected_query':key,'expected_rows':expected}
        try:
            result=ask(q,generator=llm_sql,executor=lambda s:fixture_execute(conn,s))
            record.update(actual=result,syntactic_execution=True,semantic=result['query_id']==key,exact=result['rows']==expected)
        except Exception as exc:
            record.update(error=type(exc).__name__,status='NOT_VALIDATED')
        rows.append(record)
    conn.close()
    out=Path(__file__).parent/'artifacts/llm_validation_local.json'
    out.write_text(json.dumps(rows,ensure_ascii=False,indent=2),encoding='utf-8')
    print(out)
    print(sum(r.get('exact') and r.get('semantic') for r in rows if 'exact' in r),'/',len(rows),'correct')
if __name__=='__main__': main()
