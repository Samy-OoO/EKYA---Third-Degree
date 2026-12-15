# Sahayog AI module

Sorts a disaster message into one of 5 classes:

| Class | Meaning | Example |
|---|---|---|
| request | someone asks for help | "Need food and water for 20 families in Gorkha" |
| people_affected | injured, dead, missing or displaced people | "Elderly woman injured after wall fell" |
| damage | buildings, roads, bridges, power | "Bridge destroyed near Melamchi" |
| help_offered | donations, volunteers, relief work | "Our club is collecting blankets" |
| not_actionable | prayers, news, opinions | "Praying for everyone affected" |

## Plan

1. Load labelled disaster tweets (CrisisBench and HumAID) and map their labels to our 5 classes.
2. Look at the data: how many messages are in each class, and how long they are.
3. Train and compare models, then test them on whole disasters that were never used in training.
4. Export the best model to JSON, so the PHP website can run it without Python.

## Setup (first time)

```
cd ai
python -m venv .venv
.venv\Scripts\activate
pip install -r requirements.txt
```

Data sources and licence: see `data/raw/SOURCES.md`.
