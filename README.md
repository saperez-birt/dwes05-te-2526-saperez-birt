[![Review Assignment Due Date](https://classroom.github.com/assets/deadline-readme-button-22041afd0340ce965d47ae6ef1cefeee28c7c493a6346c4f15d667ab976d596c.svg)](https://classroom.github.com/a/QOgQz-R-)
# 📘 DWES05 - Tarea de Evaluación

## 📝 Descripción general

En esta tarea llevarás a cabo la migración del servicio web que has desarrollado en PHP nativo a un proyecto con Laravel.

La entrega consiste en adaptar el código desarrollado en las UDs anteriores al framework, aprovechando la arquitectura que este proporciona. De este modo, ahorrarás trabajo y podrás desarrollar con más comodidad.

El servicio será de tipo CSR, es decir una API REST sin interfaz gráfica, por lo que se consumirá desde un cliente HTTP/REST (por ejemplo, Postman).

## 🎯 Objetivos de aprendizaje (Taxonomía de Bloom)

- Comprender la arquitectura MVC y la estructura de directorios que propone Laravel.
- Configurar y aplicar la creación de un proyecto Laravel con Composer, incluyendo la configuración básica del entorno y la conexión a base de datos.
- Aplicar el uso de Eloquent para definir modelos y acceder a la base de datos sin programar consultas manuales cuando no sea necesario.
- Implementar una API REST con endpoints y controladores para operaciones CRUD, incluyendo validaciones.
- Analizar y adaptar el código del servicio en PHP nativo para integrarlo en la estructura de Laravel.
- Evaluar y mejorar la calidad del código mediante refactorización, organización y buenas prácticas.
- Diseñar y desarrollar una API REST consumible por un cliente externo (respuestas JSON y códigos HTTP adecuados).

## 🛠️ Ejercicios

### Ejercicio 1: Implementación de la arquitectura MVC en Laravel

**Objetivo:** Migrar la estructura de tu servicio al framework.

> *No es necesario utilizar todos los objetos de la capa de modelo de datos estudiados en la UD4.*
> 
> *Laravel utiliza el ORM Eloquent para trabajar con bases de datos. Este te proporciona modelos y métodos para evitar programar parte de la capa de acceso a datos de forma manual.*

**Requisitos:**

- Crear un nuevo proyecto en Laravel utilizando Composer.
- Crear los modelos y controladores necesarios para la aplicación.
- Utilizar una base de datos (configurada en el fichero `.env`).
- Adaptar el código de tu servicio web PHP a la estructura de Laravel.
- Configurar los endpoints en el fichero `routes/api.php`.

### Ejercicio 2: Implementación de CRUD en Laravel

**Objetivo:** Desarrollar una API REST que permita gestionar recursos mediante operaciones CRUD (Create, Read, Update, Delete).

**Requisitos:**

- Crear 5 endpoints en la API:
  
  - `GET /recurso/{id}` → Obtener un recurso por ID.
  - `GET /recurso` → Obtener todos los recursos.
  - `POST /recurso` → Crear un nuevo recurso.
  - `PUT /recurso/{id}` → Actualizar un recurso existente.
  - `DELETE /recurso/{id}` → Eliminar un recurso por ID.

- Configurar los controladores en Laravel para gestionar cada operación.

- Asegurar que los métodos de los controladores están correctamente estructurados y aplican las validaciones necesarias.

- Devolver respuestas JSON coherentes y códigos HTTP adecuados (200, 201, 400, 404, etc.).

### Ejercicio 3: Respuestas

**Objetivo:** Devolver respuestas estructuradas al cliente REST.

**Requisitos:**

- Los datos deben ser serializados a formato JSON para ser enviados al cliente cuando este realice una consulta a un endpoint.

- Asegúrate de que todas las respuestas incluya:
  
  - `status`
  
  - `code`
  
  - `message`
  
  - `data` (si procede)
