from fastapi import FastAPI
from pydantic import BaseModel

app = FastAPI()

class Mhs(BaseModel):
    nama: str
    email: str

@app.post("/simpan")
def simpan(m: Mhs):
    with open("data.json", "a") as f:
        f.write(m.json() + "\n")
    return {"msg": "tersimpan"}
