# MiniApp – Pipeline CI/CD PHP + SQLite + Docker + Kubernetes (Kind)

Application PHP 8.2 minimaliste avec authentification SQLite, 100% autonome (pas de base de données externe).

## Prérequis

- Docker Desktop installé et démarré
- Kind installé (`choco install kind` ou binaire GitHub)
- kubectl installé

---

## Structure du projet

```
miniapp/
├── Dockerfile
├── docker-compose.yml
├── .dockerignore
├── docker/
│   └── apache.conf
├── k8s/
│   ├── namespace.yaml
│   ├── app-deployment.yaml   ← emptyDir pour SQLite
│   └── app-service.yaml      ← NodePort 30080
└── src/
    ├── config/
    │   └── database.php      ← PDO SQLite, auto-init
    └── public/
        ├── index.php
        ├── login.php
        ├── dashboard.php
        └── logout.php
```

---

## Étape 1 – Test local avec Docker Compose

```bash
cd c:\xampp\htdocs\miniapp

# Construire et démarrer (un seul service)
docker compose up --build -d

# Accéder à l'application
# http://localhost:8080
# Email : admin@example.com  |  Mot de passe : password

# Arrêter
docker compose down
```

---

## Étape 2 – Créer le cluster Kind

```bash
kind create cluster --name miniapp-cluster
kubectl cluster-info --context kind-miniapp-cluster
```

---

## Étape 3 – Build et chargement de l'image

```bash
cd c:\xampp\htdocs\miniapp

# Build
docker build -t test-app:latest .

# Charger dans Kind (indispensable – Kind a son propre daemon)
kind load docker-image test-app:latest --name miniapp-cluster
```

---

## Étape 4 – Déployer les manifests Kubernetes

```bash
kubectl apply -f k8s/namespace.yaml
kubectl apply -f k8s/app-deployment.yaml
kubectl apply -f k8s/app-service.yaml

# Vérifier que le pod démarre
kubectl get pods -n miniapp -w
```

---

## Étape 5 – Accéder à l'application

### Via port-forward (recommandé pour une démo)

```bash
kubectl port-forward -n miniapp service/test-app-service 8080:80
```

Ouvrir : **http://localhost:8080/login.php**

### Via NodePort (si Kind expose les ports hôtes)

```bash
# http://localhost:30080/login.php
```

---

## Identifiants de test

| Champ    | Valeur              |
|----------|---------------------|
| Email    | `admin@example.com` |
| Password | `password`          |

---

## Étape 6 – Logs et debug

```bash
# Logs de l'application
kubectl logs -l app=miniapp -n miniapp

# Shell dans le pod
kubectl exec -it \
  $(kubectl get pod -l app=miniapp -n miniapp -o jsonpath='{.items[0].metadata.name}') \
  -n miniapp -- bash

# Vérifier la base SQLite dans le pod
sqlite3 /var/www/html/data/app.db "SELECT * FROM users;"
```

---

## Étape 7 – Nettoyage

```bash
kubectl delete namespace miniapp
kind delete cluster --name miniapp-cluster
```

---

## Jenkinsfile (pipeline CI/CD)

```groovy
pipeline {
    agent any

    environment {
        IMAGE_NAME   = 'test-app'
        IMAGE_TAG    = 'latest'
        KIND_CLUSTER = 'miniapp-cluster'
        NAMESPACE    = 'miniapp'
    }

    stages {
        stage('Checkout') {
            steps { checkout scm }
        }

        stage('Build Docker Image') {
            steps {
                sh "docker build -t ${IMAGE_NAME}:${IMAGE_TAG} ."
            }
        }

        stage('Load Image into Kind') {
            steps {
                sh "kind load docker-image ${IMAGE_NAME}:${IMAGE_TAG} --name ${KIND_CLUSTER}"
            }
        }

        stage('Deploy to Kubernetes') {
            steps {
                sh """
                    kubectl apply -f k8s/namespace.yaml
                    kubectl apply -f k8s/app-deployment.yaml
                    kubectl apply -f k8s/app-service.yaml
                    kubectl rollout status deployment/miniapp -n ${NAMESPACE} --timeout=120s
                """
            }
        }

        stage('Smoke Test') {
            steps {
                sh """
                    kubectl port-forward service/test-app-service 9999:80 -n ${NAMESPACE} &
                    sleep 5
                    curl -f http://localhost:9999/login.php
                    kill %1 || true
                """
            }
        }
    }

    post {
        always { echo 'Pipeline terminé.' }
        failure { echo 'ÉCHEC – vérifier les logs ci-dessus.' }
    }
}
```

---

## Points clés – Zéro erreur PHP

| Règle | Implémentation |
|-------|---------------|
| `<?php` en première ligne sans BOM | ✅ Tous les fichiers |
| Pas de `?>` en fin de fichier | ✅ Tous les fichiers |
| `session_start()` avant tout output | ✅ login.php, dashboard.php, logout.php |
| `header()` + `exit;` immédiats | ✅ Toutes les redirections |
| SQLite auto-initialisé au 1er appel | ✅ `config/database.php` |
| Dossier `data/` créé si absent | ✅ `config/database.php` + Dockerfile |
| Aucun service externe (MySQL, Redis…) | ✅ SQLite embarqué |
