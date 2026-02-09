# Simple CRUD app built grown up


## Description

A simple crud app that also sanitize sensitive keywords

## Getting Started

### Dependencies

* Docker must be install
* PHP 8.2+


### Executing program

* First navigate to the app/Config folder and run docker compose up -d this should start the mssql server instance
* than navigate to app folder and run php dbseed.php this acts at the initial script that prepares the database,  table and loads data, its required

* the api has one endpoint localhost:{PORT}/sensitiveword
* POSTMAN API consuming
* to load the application simple spin up a local server php -S locahost:{port} this should run in the background at all costs

## Authors
* Sandile -> hope you enjoy the poem I was trying to write in this application.
