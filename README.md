# \# Lutong Pinoy – Filipino Recipe Collection

# 

# \## Project Overview

# 

# Lutong Pinoy is a web-based Filipino recipe collection system developed as our final academic project at the University of Baguio.

# 

# Our system provides users with a convenient platform to discover Filipino dishes, explore ingredients, view cooking instructions, manage recipes, and save their favorite dishes. It aims to promote Filipino cuisine through an accessible and user-friendly digital platform.

# 

# \## System Features

# 

# \- User registration, login, and logout

# \- Administrator and regular user accounts

# \- Filipino recipe collection

# \- Recipe creation, viewing, updating, and deletion

# \- Real-time recipe search using AJAX

# \- Category and ingredient filtering

# \- Recipe image uploading

# \- Favorite recipe management

# \- Role-based access control

# \- Responsive dark-themed user interface

# \- Database relationships and pivot tables

# 

# \## Technologies Used

# 

# | Technology | Purpose |

# |---|---|

# | Laravel 13 | Backend framework |

# | PHP 8.4.1+ | Server-side programming |

# | SQLite | Database management |

# | Blade | Template engine |

# | Tailwind CSS 4 | User interface styling |

# | JavaScript | Client-side functionality |

# | AJAX | Real-time search and filtering |

# | Composer | PHP dependency management |

# | Git and GitHub | Version control |

# 

# \## Installation Guide

# 

# \### System Requirements

# 

# \- PHP 8.4.1 or higher

# \- Composer

# \- SQLite PHP extensions

# \- Git

# \- Visual Studio Code (recommended)

# 

# \### Step 1: Clone the repository

# 

# ```bash

# git clone https://github.com/Nelangelocauan/lutong-pinoy.git

# cd lutong-pinoy

# ```

# 

# \### Step 2: Install dependencies

# 

# ```bash

# composer install

# ```

# 

# \### Step 3: Configure the environment

# 

# For Windows PowerShell:

# 

# ```powershell

# Copy-Item .env.example .env

# php artisan key:generate

# ```

# 

# \### Step 4: Prepare the database

# 

# ```powershell

# if (!(Test-Path database/database.sqlite)) {

# &#x20;   New-Item database/database.sqlite -ItemType File

# }

# php artisan migrate --seed

# ```

# 

# \### Step 5: Run the application

# 

# ```bash

# php artisan serve

# ```

# 

# Open the following address in your browser:

# 

# http://127.0.0.1:8000

# 

# The project includes precompiled CSS, so installing Node.js dependencies is not required for the standard local installation.

# 

# \## Demo Accounts

# 

# | Role | Email | Password |

# |---|---|---|

# | Administrator | admin@lutongpinoy.test | DemoAdmin2026! |

# | Regular User | cook@lutongpinoy.test | DemoCook2026! |

# 

# These accounts are provided for local academic demonstration purposes only.

# 

# \## Database Relationships

# 

# The system implements Laravel Eloquent relationships to organize and manage recipe information.

# 

# | Relationship | Type |

# |---|---|

# | User to Recipes | One-to-Many |

# | Recipe to User | Many-to-One |

# | Recipes to Categories | Many-to-Many |

# | Recipes to Ingredients | Many-to-Many |

# | Users to Favorite Recipes | Many-to-Many |

# 

# \### Pivot Tables

# 

# \- `category\_recipe`

# \- `ingredient\_recipe`

# \- `favorites`

# 

# The ingredient pivot table also stores ingredient amounts and positions.

# 

# \## Entity Relationship Diagram

# 

# !\[Entity Relationship Diagram](docs/erd.png)

# 

# \## System Screenshots

# 

# \### Login Page

# 

# !\[Login Page](docs/screenshots/login.png)

# 

# \### Registration Page

# 

# !\[Registration Page](docs/screenshots/register.png)

# 

# \### About Page

# 

# !\[About Page](docs/screenshots/about.png)

# 

# \## System Testing

# 

# To execute the automated Laravel tests, run:

# 

# ```bash

# php artisan test

# ```

# 

# The project includes functional tests and supporting test documentation.

# 

# \## Project Documentation

# 

# \- \[Entity Relationship Diagram](docs/erd.png)

# \- \[Technical Documentation](docs/technical-document.md)

# \- \[System Test Log](docs/test-log.csv)

# \- \[Registered Routes](docs/routes.json)

# \- \[System Screenshots](docs/screenshots)

# \- \[Recipe Sources](docs/RECIPE-SOURCES.md)

# \- \[Image Credits](docs/IMAGE-CREDITS.md)

# 

# \## Acknowledgments

# 

# Our group developed this project using Laravel and other open-source technologies. We acknowledge the original starter project, recipe reference websites, and learning resources that contributed to the development of our system.

# 

# Recipe images are AI-generated illustrations intended for educational and demonstration purposes.

# 

# \## Academic Purpose

# 

# This project was developed as a final academic requirement under the School of Information Technology at the University of Baguio.

# 

# Lutong Pinoy aims to demonstrate our understanding of web development, database management, authentication, CRUD operations, and Laravel Eloquent relationships.



