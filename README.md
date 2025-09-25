# UK E-Sports League Web Portal

A comprehensive web application for managing the UK E-Sports League tournament, featuring participant management, team statistics, and merchandise registration.

## Features

### Public Features
- **Merchandise Registration**: Users can register to receive free tournament merchandise
- **Responsive Design**: Mobile-friendly interface using Bootstrap 5
- **Form Validation**: Comprehensive client-side and server-side validation

### Admin Features
- **Secure Login**: Admin authentication with session management
- **Participant Management**: View, edit, and delete participants
- **Score Management**: Update kills and deaths for participants
- **Search Functionality**: Search participants by email/gamertag or teams by name
- **Statistics**: View individual and team K/D ratios
- **Team Management**: View team members and team statistics

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Icons**: Font Awesome 6
- **Styling**: Custom CSS with Bootstrap framework

## Database Structure

### Tables
- `merchandise`: Stores merchandise registration data
- `participant`: Stores participant information and scores
- `team`: Stores team information
- `user`: Stores admin login credentials

### Key Fields
- **Participants**: firstname, surname, email, kills, deaths, team_id
- **Teams**: name, location
- **Merchandise**: firstname, surname, email, terms

## Installation

1. **Database Setup**:
   - Import the `esports.sql` file into your MySQL database
   - Update database credentials in `dbconnect.php`

2. **Web Server**:
   - Place files in your web server directory (e.g., XAMPP htdocs)
   - Ensure PHP 7.4+ is installed
   - Enable PDO MySQL extension

3. **Configuration**:
   - Update database connection settings in `dbconnect.php`
   - Default admin credentials: username: `admin`, password: `password123`

## File Structure

```
esports/
├── index.html                          # Main landing page
├── register_form.html                  # Merchandise registration form
├── register.php                        # Registration processing
├── admin_login.html                    # Admin login form
├── login.php                          # Login processing
├── logout.php                         # Logout functionality
├── admin_menu.php                     # Admin dashboard
├── search_form.php                    # Search interface
├── search_result.php                  # Search results display
├── view_participants_edit_delete.php  # Participant management
├── edit_participant.php               # Edit participant scores
├── delete.php                         # Delete participant
├── dbconnect.php                      # Database connection
├── esports.sql                        # Database schema
├── styles.css                         # Custom CSS styles
└── README.md                          # This file
```

## Usage

### For Public Users
1. Visit the main page (`index.html`)
2. Click "Register for Merchandise" to sign up for free merchandise
3. Fill out the registration form with validation

### For Administrators
1. Click "Admin Login" from the main page
2. Use credentials: `admin` / `password123`
3. Access the admin dashboard with the following features:
   - **Search**: Find participants by email/gamertag or teams by name
   - **Manage Participants**: View all participants with edit/delete options
   - **Edit Scores**: Update kills and deaths for participants
   - **Delete Participants**: Remove participants with confirmation

## Key Features

### Security
- Session-based authentication for admin areas
- SQL injection prevention using prepared statements
- Input validation and sanitization
- CSRF protection through session management

### User Experience
- Responsive design for mobile and desktop
- Real-time form validation
- Beautiful gradient styling
- Intuitive navigation
- Confirmation dialogs for destructive actions

### Data Management
- Comprehensive participant search
- Team statistics with K/D ratio calculations
- Merchandise registration tracking
- Admin dashboard with quick statistics

## Validation

### Client-Side Validation
- Required field validation
- Email format validation
- Numeric input validation
- Real-time feedback with Bootstrap classes

### Server-Side Validation
- Data sanitization
- Type checking
- Range validation for scores
- Duplicate email prevention

## Styling

The application uses a modern design with:
- **External CSS**: All styles organized in `styles.css` for better maintainability
- **CSS Variables**: Consistent color scheme and spacing using CSS custom properties
- **Gradient backgrounds**: Beautiful purple/blue gradients throughout
- **Card-based layouts**: Clean, organized content presentation
- **Hover effects and animations**: Smooth transitions and interactive elements
- **Responsive grid system**: Mobile-first approach with Bootstrap 5
- **Custom button styles**: Gradient buttons with hover effects
- **Professional color scheme**: Consistent branding across all pages

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Security Considerations

- All admin pages require authentication
- SQL queries use prepared statements
- Input is sanitized and validated
- Session management prevents unauthorized access
- Confirmation dialogs prevent accidental deletions

## Future Enhancements

- User role management
- Tournament bracket management
- Real-time score updates
- Email notifications
- Advanced reporting
- API integration

## Support

For technical support or questions about the UK E-Sports League web portal, please contact the development team.

---

**UK E-Sports League** - Bringing competitive gaming to cities across the UK! 🎮🏆
