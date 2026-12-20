import os
from fastapi import FastAPI

app = FastAPI(title="Movie AI Recommender Service")

@app.get("/health")
def health_check():
    return {"status": "ok", "service": "movie-python-ai"}

@app.get("/recommendations/{user_id}")
def get_recommendations(user_id: int):
    # Basic recommendation hook for movie booking system
    return {"user_id": user_id, "recommendations": []}

if __name__ == "__main__":
    import uvicorn
    uvicorn.run("main:app", host="0.0.0.0", port=8001, reload=True)
