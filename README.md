# PetShelter

<img width="257" height="210" alt="Captura desde 2025-12-27 13-51-07" src="https://github.com/user-attachments/assets/d67df09c-ee6f-43ba-a487-ed93eaf6d208" />
<br><br>

## Index

- [Description](#description)
- [Propose of the project](#propose-of-the-project)
- [Tutorial](#tutorial)

<br><br>
## Description
Is an administration panel for an animal shelter which can list, create, update and delete the pets and also can administrate which animals are in foster care. Developped by Martín Morente Vargas

<br><br>
## Propose of the project
This project has the proppose of showing all my adquired knowledge with php:8.4 applying the arquitectural pattern MVC. As well as prottection and ocultation routes tecniques.

<br><br>
## Tutorial

### Application initialization
When you start the application for the first time, the login screen will appear because you haven't logged in yet.<br>
To log in, you will need to enter a nickname followed by a password. This information can be found in the init.sql file under the users table. Once you’ve done this, the dashboard screen will appear.<br><br>

![login](https://github.com/user-attachments/assets/3cf04bdd-afe3-476d-8e9b-fe434fb0fd07)

<br><br>

### Dashboard

Once inside the application, you will notice an icon located at the top left, followed by, on its right, the username of the account you logged in with and a logout link. When you click this link, it will log you out and redirect you back to the login screen.<br><br>


![Grabacindepantalladesde2025-12-2811-44-54-ezgif com-video-to-gif-converter](https://github.com/user-attachments/assets/880a6691-29b9-44f2-8d64-906b3c85c2db)

<br><br>
### Administration panel

To access the panel, you must click on the card located in the center of the dashboard. Once clicked, it will take you to the administration screen, where you will see a table displaying the animals currently available.<br>
In this window, you can create, delete, and update your animals.<br><br>

  
<img width="1913" height="948" alt="Captura desde 2025-12-28 11-48-00" src="https://github.com/user-attachments/assets/7fcc5ab5-b245-435c-976d-a368f4b5e1e2" />

<br><br>

#### Add a new animal
To add a new animal, you’ll see fillable fields at the top of the table where you can specify the name, species, age, time period, status, start date, and end date.<br>
<br>
The “time” field is a dropdown that lets you indicate whether the age is in years, months, or days. Next, the “status” field is another dropdown that allows you to choose whether the animal is adopted, not adopted, or in foster care. When selecting “in foster care,” the start and end date fields will unlock so you can fill them in.<br>
Once you’ve completed all fields, simply click the “Add” button, and you’ll automatically see the new animal appear in the table.<br><br>

![Grabacindepantalladesde2025-12-2811-48-46-ezgif com-video-to-gif-converter](https://github.com/user-attachments/assets/e0649290-4cc2-45e6-a560-99a8c6330a48)


<br><br>


![Grabacindepantalladesde2025-12-2811-55-01-ezgif com-video-to-gif-converter](https://github.com/user-attachments/assets/36188894-a9d0-4559-9001-a1c47286fa84)

<br><br>

#### Eliminate an animal
To delete an animal, simply click the “Delete” button in the actions column.<br><br>

![Grabacindepantalladesde2025-12-2811-56-11-ezgif com-video-to-gif-converter](https://github.com/user-attachments/assets/c246d33a-fa8e-48cf-a6cd-d8013e7d7f88)

<br><br>

#### Update an animal
To update an animal, click the “Update” button in the actions column, which will take you to a new screen where you can modify the fields.<br>
On this page, you’ll see the fields of the animal you want to update and will be able to edit them.<br><br>


![Grabacindepantalladesde2025-12-2813-07-01-ezgif com-video-to-gif-converter](https://github.com/user-attachments/assets/fca055ac-4158-408c-9fa3-b789a49c0af1)
<br><br>
<br><br>

If you want to try out the application, you can visit the following link: [//petShelter](http://pet-shelter-martin.duckdns.org/)
