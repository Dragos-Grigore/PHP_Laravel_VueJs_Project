import yfinance as yf
import pandas as pd


def get_history(symbol: str, period: str = "2y") -> pd.DataFrame:

    df = yf.download(
        symbol,
        period=period,
        interval="1d",
        auto_adjust=True,
        progress=False,
    )

    df = df.reset_index()

    # Elimină nivelul cu ticker-ul (AAPL)
    df.columns = df.columns.get_level_values(0)

    # Litere mici
    df.columns = [c.lower() for c in df.columns]

    print(df.columns)

    if df.empty:
        raise Exception("No historical data found.")

    df = df.reset_index()

    return df[
        [
            "date",
            "open",
            "high",
            "low",
            "close",
            "volume",
        ]
    ]


if __name__ == "__main__":

    df = get_history("AAPL")

    print(df.head())

    print(df.tail())