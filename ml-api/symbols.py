import pandas as pd


def get_symbols():

    return [
        "AAPL",
        "MSFT",
        "NVDA",
        "AMZN",
        "GOOGL",
        "META",
        "TSLA",
        "AMD",
        "NFLX",
        "INTC",
        "ORCL",
        "IBM",
        "CSCO",
        "QCOM",
        "ADBE",
        "CRM",
        "AVGO",
        "TXN",
        "AMAT",
        "MU",
        "SHOP",
        "UBER",
        "PYPL",
        "PANW",
        "SNOW",
        "PLTR",
        "ARM",
        "NOW",
        "ADI",
        "KLAC",
        "LRCX",
        "MSTR",
        "ANET",
        "CDNS",
        "CRWD",
        "FTNT",
        "INTU",
        "MRVL",
        "NXPI",
        "ON",
        "ASML",
        "DELL",
        "HPQ",
        "WDC",
        "STX",
        "TTD",
        "ZS",
        "DOCU",
        "DDOG",
        "MDB",
    ]


if __name__ == "__main__":

    symbols = get_symbols()

    print(len(symbols))
    print(symbols)