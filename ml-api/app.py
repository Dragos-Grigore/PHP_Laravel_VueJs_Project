from fastapi import FastAPI, HTTPException

from predictor import StockPredictor
from market_data import get_history

app = FastAPI(title="Stock Prediction API")

predictor = StockPredictor()

model = predictor.load_model("stock_model")


@app.get("/")
def home():

    return {
        "message": "Stock Prediction API"
    }


@app.get("/predict/{symbol}")
def predict(symbol: str):

    try:

        df = get_history(symbol.upper())

        prediction = predictor.predict(
            model,
            df,
            symbol.upper(),
        )

        current = float(df.iloc[-1]["close"])

        difference = prediction - current

        return {

            "symbol": symbol.upper(),

            "current_price": round(current, 2),

            "predicted_price": round(prediction, 2),

            "difference": round(difference, 2),

            "difference_percent": round(
                difference / current * 100,
                2,
            ),
        }

    except Exception as e:

        raise HTTPException(
            status_code=400,
            detail=str(e),
        )