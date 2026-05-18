@echo off
title Crear estructura sistema cotizador

echo ================================
echo CREANDO SISTEMA DE COTIZACIONES
echo ================================

:: Crear carpetas principales
mkdir config
mkdir clientes
mkdir productos
mkdir cotizaciones
mkdir assets
mkdir assets\css
mkdir assets\js

:: Crear archivos raíz
type nul > index.php
type nul > login.php
type nul > dashboard.php
type nul > logout.php

:: Config
type nul > config\db.php

:: Clientes
type nul > clientes\index.php
type nul > clientes\crear.php
type nul > clientes\editar.php

:: Productos
type nul > productos\index.php
type nul > productos\crear.php
type nul > productos\editar.php

:: Cotizaciones
type nul > cotizaciones\index.php
type nul > cotizaciones\nueva.php
type nul > cotizaciones\guardar.php
type nul > cotizaciones\ver.php
type nul > cotizaciones\pdf.php

:: Assets
type nul > assets\css\estilo.css
type nul > assets\js\cotizacion.js

:: Base de datos
type nul > database.sql

echo.
echo ================================
echo ESTRUCTURA CREADA CORRECTAMENTE
echo ================================
pause