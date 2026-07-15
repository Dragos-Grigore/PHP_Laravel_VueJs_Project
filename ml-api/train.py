import pandas as pd

from predictor import StockPredictor
from market_data import get_history
from symbols import get_symbols

predictor = StockPredictor()

frames = []

symbols = get_symbols()

print(f"Downloading {len(symbols)} stocks...")

for symbol in symbols:

    try:

        print(f"Downloading {symbol}")

        df = get_history(symbol)

        df["symbol"] = symbol

        frames.append(df)

    except Exception as e:

        print(f"Skipped {symbol}: {e}")

dataset = pd.concat(frames, ignore_index=True)

print()

print(f"Dataset size: {len(dataset)} rows")

model, metrics = predictor.train(dataset)

predictor.save_model("stock_model", model)

print()

print("Training completed!")

print(f"MAE: {metrics['mae']:.2f}")

print(f"R² : {metrics['r2']:.3f}")