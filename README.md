<p align="center"><a href="http://145.24.237.139/" target="_blank"><img src="./public/favicon.ico" width="400" alt="SeaClear Logo"></a></p>

<p align="center">
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# SeaClear
> **Important:** SeaClear's virtual machine is scheduled to remain available until the end of January 2027. The website may no longer be accessible after this date.
> 
<h2 align="center">   <a href="[http://145.24.237.139/](http://145.24.237.139/)" target="\_blank"> SeaClear Website  </a></h2>

## Table of Contents

1. [About SeaClear](#about-seaclear)
2. [Features](#features)
3. [Installation & Deployment](#installation--deployment)
4. [Project Map & Location Grouping](#project-map--location-grouping)
5. [Edge Cases](#edge-cases)
6. [Entity Relationship Diagram](#entity-relationship-diagram)
7. [External Libraries & APIs](#external-libraries--apis)
8. [Troubleshooting](#troubleshooting)
9. [License](#license)

---

## About SeaClear

SeaClear is a web application developed as part of the TLE 2 project.

The project focuses on connecting donors with environmental cleanup initiatives by providing a platform where users can discover projects, explore their locations, and learn more about the initiatives they can support.

Our primary target audience consists of individual donors who want to feel connected to an organization and see the tangible impact of their donations.

Our main objective is to connect users with environmental initiatives and maintain that connection through transparency, accessibility, and engagement.

## Features
SeaClear provides several features that allow users to explore environmental projects and support cleanup initiatives.

**Project Management**

- Create, edit and delete environmental projects.
- View project descriptions, locations and results.
- Organize projects according to their geographical locations.
- Filter projects based on their available information and status.

**Interactive Map**

- Explore projects through an interactive world map.
- Display project locations using map markers.
- Group projects sharing the same geographical location.
- Navigate between project cards and their corresponding map locations.

**Donation System**

- Make one-time or monthly donations.
- Choose between EUR and USD.
- Select a geographical donation region.
- Choose an available payment method.
- Handle donations from registered and guest users.
- Receive donation confirmation.

**User Management**

- Register and log in to an account.
- Access functionality according to user permissions.
- Restrict administrative actions to authorized users.

## Installation & Deployment

### Requirements

Before installing SeaClear, make sure the following software is available:

- PHP (compatible with the version specified in `composer.json`).
- Composer.
- Node.js and npm.
- A supported database configured for the application.
- Git (optional, for cloning the repository).

### Local Installation

Clone the repository:

```bash
git clone <repository-url>
cd seaclear
```

Install the required dependencies:

```bash
composer install
npm install
```

Create your environment configuration:

```bash
cp .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

Configure your database credentials and other required environment variables in the `.env` file.

Run the database migrations:

```bash
php artisan migrate
```

Create the public storage symlink:

```bash
php artisan storage:link
```

Build the frontend assets:

```bash
npm run build
```

Finally, start the development environment:

```bash
composer run dev
```

The application should now be accessible through the local development URL displayed in your terminal, usually:

`http://127.0.0.1:8000`

### Production Deployment

SeaClear is deployed on an Ubuntu virtual machine using Nginx and PHP-FPM.

Remember that the production `.env` file contains environment-specific configuration and should not be committed to the repository.

## Project Map & Location Grouping

SeaClear includes an interactive map on its Projects page, allowing users to explore environmental projects based on their geographical locations.

The map uses Leaflet to display project locations through interactive markers.

Projects that share the same geographical location are grouped together to prevent overlapping markers and make navigation easier.

Selecting a project allows users to navigate to its corresponding map location and view additional information through a project modal.

### Location Grouping
Projects are grouped by country using their country name, converted to lowercase for comparison. Projects without a country are kept in separate groups. Within each group, projects are sorted by ID, with the newest project displayed first.

### Map Interaction
Users can click a map marker to open its country folder and view the associated projects. Clicking a project card moves the map to its location. Selecting View Project opens the project details modal, where users can view or edit project information. Available actions depend on the project's status.

## Edge Cases

- **Multiple projects in one country:** Projects are grouped into one marker and displayed in a folder.
- **Missing coordinates:** Projects require valid coordinates before they can be saved.
- **Different statuses:** Filters separate projects by status; Donate is only available for projects marked In Progress.
- **No filter results:** The project list displays no matching projects.
- **Missing country:** Projects without a country are placed in separate groups.
- **Invalid map configuration:** The map may fail to load if its tile configuration or API key is incorrect.
- **Selecting projects:** Each project can be selected individually from its country folder, even when several share a location.

## Entity Relationship Diagram

The following diagram illustrates the database structure used by SeaClear, including its tables and relationships.

\<!-- ERD image to be added once finalized. -->

\<p align="center">   \<img src="" alt="SeaClear Entity Relationship Diagram"> \</p>

## External Libraries & APIs

SeaClear uses several external libraries and services to provide its functionality.

### Leaflet

[Leaflet](https://leafletjs.com/) is an open-source JavaScript library used to create the interactive map on the Projects page.

It handles map rendering, navigation, zooming, and interactive markers.

### CARTO

[CARTO](https://carto.com/) provides the map tile service used to display the geographical map.

The application uses the `VITE_CARTO_API_KEY` environment variable for its map configuration.

If your CARTO configuration requires an API key, make sure to provide a valid key in your local or production `.env` file.

```env
VITE_CARTO_API_KEY=
```

Do not commit private API credentials to the repository.

## Troubleshooting

### The map does not load

Check the following:

- Make sure the map configuration is correct.
- Verify that the required environment variables are present.
- Check the browser console for JavaScript errors.
- Ensure the map tile service is accessible.

### Changes are not appearing

Try rebuilding the frontend assets:

```bash
npm run build
```

If you are running the development environment, make sure the Vite development server is running correctly.

### Database connection problems

Verify the database credentials in your `.env` file and ensure that the database server is running.

You can also check whether the required migrations have been executed:

```bash
php artisan migrate:status
```

## License

SeaClear uses the Laravel framework, which is open-source software licensed under the [MIT License](https://opensource.org/licenses/MIT).
