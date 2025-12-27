# PetShelter

<img width="257" height="210" alt="Captura desde 2025-12-27 13-51-07" src="https://github.com/user-attachments/assets/d67df09c-ee6f-43ba-a487-ed93eaf6d208" />
<br><br>

## Indice

- [Description](#description)
- [Project proppouse](#propose-of-the-project)
<br><br>
## Description
Is an administration panel for an animal shelter which can list, create, update and delete the pets and also can administrate which animals are in foster care. Developped by Martín Morente Vargas

<br><br>
## Propose of the project
This project has the proppose of showing all my adquired knowledge with php:8.4 applying the arquitectural pattern MVC. As well as prottection and ocultation routes tecniques.

<br><br>
## Tutorial

### Application innitialization
Cuando inicializas la aplicación por primera te saltará la pantalla de login debido a que no has iniciado sesión.
Para iniciar sesión tendrás que introducir un nickname seguido de una contraseña, dichos información está descrita en el archivo init.sql tabla usuarios. Una vez realizado esto nos saltará la pantalla de dashboard.
<br><br>

// Video
<br><br>

### Dashboard

Una vez dentro de la aplicación podremos observar que tenemos el icono situado arriba a la izquierda seguido a su derecha del nombre del usuario con el cual te logeaste con un enlace de cerrar sesión, dicho el cual cuando lo pulsas te cerrará la sesión y te redirigirá a la pantalla de login nuevamente.
<br><br>
// Video


<br><br>
### Administration pannel

Para entrar en el panel tendremos que pulsar en la card que tendremos en el centro del dashboard. Una vez pulsada nos llevará a la pantalla de administración el cuál veremos una tabla en el que se mostrarán los animales que hay en este momento.<br>
En esta ventana podremos crear, borrar y actualizar a nuestros animales.
<br><br>
// IMG

<br><br>

#### Add a new animal
Para añadir un nuevo animal podremos observar que tendremos unos campos rellenables en el tope de la tabla los cuáles podremos indicar el nombre, especie, edad, tiempo, estado, fecha inicio y fecha fin.
<br>
<br>
El campo tiempo es un desplegable que nos indica si la edad es en años, meses o días. Seguido tenemos el campo estado que es otro desplegable que indica si el animal está adoptado no adoptado o en acogida. Al seleccionar en acogida veremos como los campos fecha inicio y fin se desbloquearán para poder rellenarlos.<br>
Una vez que se rellenemos los campos solo tendrás que pulsar el botón añadir y automáticamente verás el nuevo animal agregado en la tabla.
<br><br>

// Video agregación sin acogida

<br><br>

// Video agregación con acogida
<br><br>


#### Eliminate an animal
Para borrar un animal simplemente tendremos que pulsar el botón elminar en la columna de acciones
<br><br>
// Video borrando animal
<br><br>


#### Update an animal
Para actualizar un animal tendremos que pulsar el botón de actualizar en la columna de acciones el cuál nos mandará a una nueva pantalla en el cual podremos actualizar los campos.
<br><br>

// Video llendo a la ventana actualización

<br><br>
En la página verás los campos del animal que quieres actualizar y podrás editarlo.
<br><br>
// Video actualizando los datos
<br><br>
<br><br>

Si queréis probar la aplicación podréis ir al siguiente enlace: //enlace-subida
