# Ride Sharing for Office and University (MVC)

## Structure

```
Ride_Sharing_for_Office_and_University/
├── index.php                 opens View/Common/index.html
├── Model/
│   ├── Database/             database.php (shared connection and tables), passenger_database.php
│   ├── Admin/                users, rides, complaints, reports queries
│   ├── Driver/               vehicle, ride, request and profile queries
│   ├── Passenger/            search_rides.php
│   └── Organization_Manager/ the six Organization Manager model files
├── View/
│   ├── Common/               home, login, registration, profile, password pages
│   ├── Admin/  Driver/  Passenger/  Organization_Manager/
│   ├── CSS/  JavaScript/  Images/     one subfolder per module
├── Controller/
│   ├── Authentication/       login, logout, registration, password, profile, session.php
│   ├── Admin/  Driver/  Passenger/  Organization_Manager/
│   └── AJAX_JSON/            Admin/  Driver/  Passenger/
├── uploads/                  driver profile photos
└── docs/                     module READMEs
```

## Run with XAMPP

1. Put this folder in `C:\xampp\htdocs\`. Keep the name `Ride_Sharing_for_Office_and_University`, because the session cookie path uses it.
2. Start Apache and MySQL. The `ride_sharing` database and its tables are created automatically.
3. Open `http://localhost/Ride_Sharing_for_Office_and_University/`
4. Organization Manager has its own login at `Controller/Organization_Manager/login.php`. The main login also works for that role.

## Members

| Member | Part |
|---|---|
| Member-1 | Admin, Authentication, Common pages, shared database |
| Member-2 | Driver, uploads |
| Member-3 | Passenger |
| Member-4 | Organization Manager |

Every part needs the Member-1 files (login, session and database).
