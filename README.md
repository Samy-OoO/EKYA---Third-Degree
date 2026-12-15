# Sahayog

**An AI-Assisted Relief Coordination Platform for Disaster Response in Nepal.**

Sahayog is an integrated disaster relief coordination platform designed to help organisations manage incoming help requests, identify urgent incidents, coordinate response teams, and track relief supplies.

The platform combines a PHP-based web application, a Java desktop application, and a machine learning model to streamline disaster response operations.

## Features

- **Incident Management:** Collect, track, verify, and manage disaster-related reports.
- **AI-Powered Classification:** Automatically classify incoming messages into five categories:
  - Request for Help
  - People Affected
  - Damage
  - Help Offered
  - Not Actionable
- **Duplicate Detection:** Identify and merge reports referring to the same incident.
- **Live Incident Map:** Visualise incidents using Leaflet and OpenStreetMap.
- **Priority Management:** Identify urgent incidents using rule-based scoring.
- **Team Coordination:** Assign response teams based on proximity and availability.
- **Relief Supply Management:** Monitor stock, distribute supplies, and track inventory.
- **Role-Based Access:** Separate functionality for reporters, volunteers, operators, coordinators, and administrators.

## Applications

| Component       | Description                                                                             |
| --------------- | --------------------------------------------------------------------------------------- |
| Web Application | Report submission, incident tracking, dashboards, and coordination                      |
| Admin Desk      | Java desktop application for incident triage, team assignment, and inventory management |
| ML Classifier   | Classifies disaster-related messages and provides prediction confidence and keywords    |

## Tech Stack

**Frontend**

- HTML5
- CSS3
- JavaScript
- Fetch API
- Leaflet
- OpenStreetMap

**Backend**

- PHP 8
- MySQL / MariaDB
- PDO
- Custom MVC Architecture

**Desktop Application**

- Java 17
- Java Swing
- JDBC
- Maven

**Machine Learning**

- Python 3
- Pandas
- Scikit-learn
- Matplotlib

**Testing & Development**

- JUnit 5
- Git & GitHub
- XAMPP
- Visual Studio Code
- IntelliJ IDEA

## Machine Learning

The classifier uses publicly available, human-labelled disaster datasets, including **CrisisBench** and **HumAID**.

The project evaluates three classification algorithms:

- Naive Bayes
- Logistic Regression
- Linear Support Vector Machine (SVM)

TF-IDF is used for text feature extraction, with grouped cross-validation and hyperparameter tuning for model evaluation.

## Project Team

**Team Third Degree**

- Bishesh Subedi
- Ishan Upadhyay
- Samyak Shakya

## Project Scope

Sahayog is designed as a decision-support system for disaster response in Nepal.

- The current classifier supports English messages only.
- Nepali-language classification is outside the current scope.
- Urgency, location, number of affected people, and trust scores are determined through rule-based checks.
- SMS and email integrations are simulated.
- All incidents require coordinator verification before response actions are taken.

---

**Sahayog — Help. Coordinate. Respond.**

_EKYA Capstone Project | Level 5 | Semester 1_
