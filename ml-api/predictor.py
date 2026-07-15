from pathlib import Path

import joblib
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error, r2_score
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import LabelEncoder

class StockPredictor:

    def __init__(self):

        self.models_dir = Path("models")

        self.models_dir.mkdir(exist_ok=True)

        self.encoder = LabelEncoder()

    def prepare_data(self, df):

        df = df.copy()

        df["symbol"] = self.encoder.fit_transform(df["symbol"])

        for i in range(1, 6):

            df[f"close_lag_{i}"] = (
                df.groupby("symbol")["close"].shift(i)
            )

        df["target"] = (
            df.groupby("symbol")["close"].shift(-1)
        )

        df = df.dropna()

        features = [

            "symbol",

            "close_lag_1",
            "close_lag_2",
            "close_lag_3",
            "close_lag_4",
            "close_lag_5",
        ]

        X = df[features]
        y = df["target"]

        return X, y

    def train(self, df):

        X, y = self.prepare_data(df)

        X_train, X_test, y_train, y_test = train_test_split(
            X,
            y,
            test_size=0.2,
            shuffle=False,
        )

        model = RandomForestRegressor(
            n_estimators=200,
            random_state=42,
        )

        model.fit(X_train, y_train)

        predictions = model.predict(X_test)

        mae = mean_absolute_error(y_test, predictions)
        r2 = r2_score(y_test, predictions)

        metrics = {
            "mae": float(mae),
            "r2": float(r2),
        }

        return model, metrics

    def predict(self, model, df, symbol):

        encoded_symbol = self.encoder.transform([symbol])[0]

        latest = [[

            encoded_symbol,

            df.iloc[-1]["close"],
            df.iloc[-2]["close"],
            df.iloc[-3]["close"],
            df.iloc[-4]["close"],
            df.iloc[-5]["close"],

        ]]

        return float(model.predict(latest)[0])
    
    def save_model(self, symbol, model):

        path = self.models_dir / f"{symbol}.pkl"

        joblib.dump(
            {
                "model": model,
                "encoder": self.encoder,
            },
            path,
        )


    def load_model(self, symbol):

        path = self.models_dir / f"{symbol}.pkl"

        data = joblib.load(path)

        self.encoder = data["encoder"]

        return data["model"]