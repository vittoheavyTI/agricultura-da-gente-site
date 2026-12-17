#!/usr/bin/env python3
"""Atualiza cotacoes.json a partir da página pública de cotações.

Regras de segurança editorial:
- só grava se TODOS os itens forem encontrados com valor, variação e data;
- valida faixas plausíveis e idade máxima de cada cotação;
- se a fonte mudar de layout ou falhar, sai com erro e preserva o arquivo
  anterior (o site continua mostrando a última cotação com a data dela);
- nunca inventa nem interpola valor.

Fontes exibidas no site com atribuição. Indicadores CEPEA/ESALQ são
distribuídos sob CC BY-NC: uso comercial exige autorização do CEPEA.
"""
import html
import json
import re
import sys
import urllib.request
from datetime import date, datetime, timezone
from pathlib import Path

URL = "https://www.noticiasagricolas.com.br/cotacoes/"
ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "cotacoes.json"
NUM = r"([\d.]+,\d+)"
VAR = r"([+-]?\d+,\d+)\s*%?"
DATE = r"(\d{2}/\d{2}/\d{4})"


def parse_number(text):
    return float(text.replace(".", "").replace(",", "."))


def parse_date(text):
    return datetime.strptime(text, "%d/%m/%Y").date()


def clean(raw):
    raw = re.sub(r"(?is)<(script|style).*?</\1>", " ", raw)
    raw = re.sub(r"(?s)<[^>]+>", " ", raw)
    return re.sub(r"\s+", " ", html.unescape(raw)).strip()


def find(pattern, text, label):
    match = re.search(pattern, text, re.I)
    if not match:
        raise ValueError(f"não encontrei {label} na fonte")
    return match


def dated(pattern, text, label, value_group=2, var_group=3, date_group=1):
    m = find(pattern, text, label)
    return parse_number(m.group(value_group)), parse_number(m.group(var_group)), parse_date(m.group(date_group))


def updated_after(pattern, text, label):
    """Valor/variação aparecem antes de 'Atualizado em: DD/MM/AAAA'."""
    m = find(pattern + r".{0,900}?Atualizado em:\s*" + DATE, text, label)
    return parse_number(m.group(1)), parse_number(m.group(2)), parse_date(m.group(3))


def main():
    request = urllib.request.Request(
        URL,
        headers={"User-Agent": "AgriculturaDaGente-cotacoes/1.0 (+https://vittoheavyti.github.io/agricultura-da-gente-site/)"},
    )
    with urllib.request.urlopen(request, timeout=30) as response:
        text = clean(response.read().decode("utf-8", "ignore"))

    boi = dated(r"Boi Gordo \(média SP/@\)\s*" + NUM + r"\s*" + VAR + r".{0,500}?Valores do dia:\s*" + DATE,
                text, "boi gordo", value_group=1, var_group=2, date_group=3)
    soja = dated(r"Indicador da Soja Cepea/Esalq - Paraná.{0,300}?" + DATE + r"\s*" + NUM + r"\s*" + VAR,
                 text, "soja Paraná")
    milho = dated(r"Indicador do Milho Esalq/B3.{0,300}?" + DATE + r"\s*" + NUM + r"\s*" + VAR,
                  text, "milho")
    cafe = dated(r"Café Arábica \(sc\. 60Kg\)\s*" + NUM + r"\s*" + VAR + r".{0,500}?Valores do dia:\s*" + DATE,
                 text, "café arábica", value_group=1, var_group=2, date_group=3)
    cacau = updated_after(r"Cotação Cacau BR.{0,300}?Convencional\s*BA\s*" + NUM + r"\s*" + VAR + r"\s*Arroba",
                          text, "cacau BA")
    feijao = updated_after(r"Preços do Feijão Preto Tipo 1.{0,400}?Curitiba\s*" + NUM + r"\s*" + VAR,
                           text, "feijão preto")
    arroz = dated(r"Indicador Arroz em Casca.{0,300}?" + DATE + r"\s*" + NUM + r"\s*" + VAR,
                  text, "arroz")
    leite = updated_after(r"Leite - Preços ao Produtor.{0,700}?\bBA\s*" + NUM + r"\s*" + VAR,
                          text, "leite BA")

    spec = [
        ("Boi gordo · média SP", boi, "R$/@", "CEPEA/ESALQ via Notícias Agrícolas", 100, 900, 10),
        ("Soja · Paraná", soja, "R$/saca 60 kg", "CEPEA/ESALQ via Notícias Agrícolas", 50, 400, 10),
        ("Milho · ESALQ/B3", milho, "R$/saca 60 kg", "CEPEA/ESALQ via Notícias Agrícolas", 20, 200, 10),
        ("Café arábica", cafe, "R$/saca 60 kg", "CEPEA/ESALQ via Notícias Agrícolas", 500, 5000, 10),
        ("Cacau convencional · BA", cacau, "R$/@", "Mercado do Cacau via Notícias Agrícolas", 50, 1000, 10),
        ("Feijão preto · Curitiba", feijao, "R$/saca 60 kg", "CEPEA/CNA via Notícias Agrícolas", 80, 900, 15),
        ("Arroz em casca · RS", arroz, "R$/saca 50 kg", "ESALQ/Senar-RS via Notícias Agrícolas", 30, 250, 10),
        ("Leite ao produtor · BA", leite, "R$/litro", "CEPEA/ESALQ via Notícias Agrícolas", 1, 8, 60),
    ]
    today = date.today()
    items = []
    for label, (value, variation, when), unit, source, low, high, max_age in spec:
        age = (today - when).days
        if not (low <= value <= high):
            raise ValueError(f"{label}: valor fora da faixa plausível: {value}")
        if age < -1 or age > max_age:
            raise ValueError(f"{label}: cotação velha ou futura demais: {when.isoformat()}")
        items.append({
            "label": label,
            "value": value,
            "unit": unit,
            "variation": variation,
            "date": when.isoformat(),
            "source": source,
        })

    previous = {}
    if OUT.exists():
        try:
            previous = json.loads(OUT.read_text(encoding="utf-8"))
        except json.JSONDecodeError:
            previous = {}
    if previous.get("items") == items:
        print("cotações sem mudança; arquivo preservado")
        return 0

    payload = {
        "updated_at": datetime.now(timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ"),
        "source_url": URL,
        "items": items,
    }
    OUT.write_text(json.dumps(payload, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print(f"cotacoes.json atualizado com {len(items)} itens")
    return 0


if __name__ == "__main__":
    try:
        raise SystemExit(main())
    except Exception as exc:  # preserva o arquivo anterior em qualquer falha
        print(f"ERRO: {exc}", file=sys.stderr)
        raise SystemExit(1)
