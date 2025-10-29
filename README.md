# 🐾 iLoveVet: Veterinary and Pet Health Management System

## 📘 Project Title and Short Description
iLoveVet is a web-based veterinary and pet health management system designed to streamline operations for veterinary clinics.  
It allows admins, staff, and pet owners to manage appointments, treatments, vaccinations, and pet profiles — all in one centralized system.  
The system ensures a more organized, accessible, and digital approach to pet healthcare management.



##  Features Implemented
### For Admins
- Manage users (add, edit, delete)
- View and manage appointments
- View all registered pets
- Manage vaccination and treatment records
- Generate summary reports

###  For Staff
- Manage and update appointments
- Record pet treatments and vaccinations
- View reports and pet data

###  For Pet Owners (Users)
- Register and manage their pets
- Book appointments online
- View treatment history and vaccination records
- Update personal profile

###  General Features
- Role-based access control (Admin, Staff, User)
- Secure login and registration system
- Responsive design (mobile and desktop)
- Real-time alerts for CRUD actions
- Session-based authentication
- Activity logs for accountability

---

##  Setup Instructions (How to Run Locally)

1. **Install XAMPP** or any PHP + MySQL server.
2. Copy the project folder `iLoveVet` into your `htdocs` directory.
3. Import the provided database:
   - Open **phpMyAdmin**
   - Create a database named `veterinary_management_system`
   - Import the SQL file:  
     📄 `veterinary_management_system (2).sql`
4. Access the system in your browser: 👉 http://localhost/iLoveVet/index.php
5. Register or log in using your assigned role.

## Database Structure
 Table Name                                      
 `users`          Stores all system users (admin, staff, user)        
 `pets`           Contains registered pets and their details           
 `appointments`   Holds appointment requests and statuses              
 `treatments`     Records pet treatments, medications, and next visits 
 `vaccinations`   Tracks vaccination data and due dates                
 `activity_logs`  Records login and user activities                    
 `vaccine_types`  Records of the available types of vaccine.

 Columns
## users
id (PK)
firstName
lastName
midInitial
email
password
role (admin, staff, user)
contact_number
address fields (house_no, street, barangay, city, province)

## pets
id (PK)
owner_id (FK → users.id)
pet_name
species
breed
birth_date
sex
notes
created_at

## appointments
id (PK)
pet_id (FK → pets.id)
owner_id (FK → users.id)
appoitment_date

reason
status (Pending, Approved, Cancelled)

## treatments
id (PK)
pet_id (FK → pets.id)
treatment_type
diagnosis
treatment
medication
treatment_date
next_visit

## vaccinations
id (PK)
pet_id (FK → pets.id)
vaccine_name
date_administered
next_due_date
description
notes
status

## activity_logs
log_id
user_id
action
entity
entity_id
timestamp

## vaccine_types
id
name
description

## List of PHP functions and their purposes.

## Root Directory
index.php — The homepage of the iLoveVet system with sections like Home, About, Services, and Contact. It’s the public-facing landing page for visitors.

login.php — The login page where users, staff, and admins can log in to their accounts.

register.php — The registration page that allows new users to create an account in the system.

logout.php — Ends the active session of a logged-in user and redirects them to the login or homepage.

dashboard_admin.php — The main dashboard for the admin, showing system statistics and quick access to admin tools.

dashboard_staff.php — The main dashboard for staff members, showing relevant veterinary data and quick navigation.

dashboard_user.php — The user’s dashboard that displays pet records, appointments, and personal details.

## pages/admin/

appointments.php — Allows the admin to view, manage, and update all appointment records in the system.

manage_users.php — Enables the admin to manage user accounts, including adding, editing, or removing users.

pets.php — Displays all registered pets in the system, with options to manage their profiles and owners.

reports.php — Provides data summaries and reports (such as total pets, treatments, and appointments) for admin review.

treatments.php — Shows all treatment records of pets; admins can monitor or manage them.

vaccinations.php — Displays and manages vaccination records of all pets under the system.

## pages/staff/

appointments.php — Allows veterinary staff to manage their assigned appointments and check schedules.

pets.php — Enables staff to view and update pet profiles and health records.

reports.php — Provides staff-level reports and summaries (e.g., appointments handled, treatments given).

treatments.php — Used by staff to record or update treatments given to pets.

vaccinations.php — Used by staff to log and manage vaccinations administered to pets.

## pages/users/

dashboard_user.php — The user dashboard where pet owners can view appointments, vaccination schedules, and treatment history.

appointments.php — Allows users (pet owners) to schedule, view, or cancel their pet appointments.

mypets.php — Displays all pets registered by the logged-in user, including their profiles and details.

profile.php — The user’s personal profile page for editing account information and contact details.

treatment_history.php — Shows all past treatments received by the user’s pets.

vaccination_records.php — Displays vaccination logs and upcoming schedules for each pet.


## List of API endpoints and their purposes.
## Appointments API
addAppointment.php	Adds a new appointment record (used by admin or staff).
addUserAppointment.php	Allows a logged-in user to book an appointment for their registered pet.
cancelAppointment.php	Cancels an existing appointment by updating its status.
deleteAppointment.php	Permanently removes an appointment record from the database.
getAll.php	Retrieves all appointments, typically for admin overview.
getAppointments.php	Fetches appointment data with optional filters or conditions.
getAppointmentsNext7.php	Gets all appointments scheduled for the next seven days.
getByUser.php	Fetches all appointments belonging to a specific logged-in user.
getNext7.php	Returns upcoming appointments within the next seven days (alternate or simplified endpoint).
getTrends.php	Returns statistical data on appointment trends for analytics.
getUpcoming.php	Fetches appointments that are upcoming but not yet completed or canceled.
getUserAppointments.php	Retrieves all appointments made by a specific user (user dashboard).
updateAppointment.php	Updates appointment details such as date, time, or treatment type.

## Charts API
getAppointmentTrends.php	Provides appointment data for generating trend charts (weekly/monthly).
getSpeciesDistribution.php	Generates species distribution data (for pie or bar charts).
getTopTreatments.php	Fetches the most frequently used treatments for statistical charts.
getVaccinationStatus.php	Displays vaccination completion and pending statistics for visualization.

## Pets API
addPet.php	Adds a new pet record to the database (admin/staff use).
addUserPet.php	Allows a user to register their pet under their account.
deletePet.php	Deletes a pet record from the database (admin-level).
deleteUserPet.php	Allows a user to remove one of their registered pets.
getOne.php	Retrieves details of a specific pet by its ID.
getPets.php	Fetches all pets in the system (for admin view).
getPetsByUser.php	Retrieves pets registered by a specific user.
getUserPets.php	Same as above, used for user dashboard.
getUserSpeciesStats.php	Returns pet species statistics per user for data visualization.
updatePet.php	Updates pet information (admin/staff side).

## Reports API
getLogs.php	Retrieves activity logs or report data for admin reporting module.

## Treatments API
addTreatment.php	Adds a new treatment record to the system.
deleteTreatment.php	Deletes a treatment entry from the database.
getOne.php	Retrieves detailed information about a single treatment.
getTreatments.php	Fetches all treatments available in the system.
getTreatmentsList.php	Returns a simplified list of treatments (for dropdown selection).
getUserTreatmentHistory.php	Fetches the full treatment history for a specific user or pet.
getUserTreatments.php	Displays treatments linked to a user’s appointments.
updateTreatment.php	Updates an existing treatment record.

## Users API
addUser.php	Creates a new user account (admin-level registration).
deleteUser.php	Removes a user from the system.
getUserById.php	Retrieves details of a specific user.
getUsers.php	Fetches all user accounts (admin panel).
updateProfile.php	Allows logged-in users to update their personal information.
updateUser.php	Allows admin or staff to edit user details.

## Vaccinations API
addVaccination.php	Adds a new vaccination record to a pet.
deleteVaccination.php	Deletes a vaccination record.
getOne.php	Retrieves detailed vaccination information by ID.
getUserVaccinations.php	Displays vaccination history for a user’s pets.
getVaccinations.php	Fetches all vaccination records in the system.
getVaccineTypes.php	Returns the list of vaccine types for dropdown selection.
updateVaccination.php	Updates an existing vaccination record. 
