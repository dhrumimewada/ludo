# Ludo Game

A browser-based implementation of the classic Indian board game Ludo, built with PHP and JavaScript. This is a single-browser multiplayer game where 4 players can play in turns on the same computer.

## Table of Contents
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Project Structure](#project-structure)
- [How to Run](#how-to-run)
- [How to Play](#how-to-play)
- [Game Rules](#game-rules)
- [Features](#features)
- [Technologies Used](#technologies-used)
- [Browser Support](#browser-support)
- [Troubleshooting](#troubleshooting)

## Prerequisites

Before setting up this project, ensure you have the following installed:

1. **XAMPP** (or any PHP-enabled web server)
   - Download from: https://www.apachefriends.org/
   - Includes Apache, PHP, and MySQL

2. **PHP 5.6+** (usually included with XAMPP)
   - Verify: Open terminal/command prompt and run `php -v`

3. **Modern Web Browser**
   - Google Chrome (recommended)
   - Firefox
   - Safari
   - Edge

4. **Text Editor** (optional, for code modifications)
   - VS Code
   - Sublime Text
   - Notepad++

## Installation

### Step 1: Extract/Clone Project Files

```bash
# Navigate to XAMPP htdocs directory
cd C:\xampp\htdocs

# If you have git, clone the repository
git clone <repository-url> ludo-d

# OR manually copy the project folder to htdocs and rename it to "ludo-d"
```

The project folder should be named `ludo-d` for the AJAX routes to work correctly.

### Step 2: Start XAMPP Server

1. Open **XAMPP Control Panel**
2. Click **Start** button for **Apache** module
3. Verify Apache is running (should show green indicator)

### Step 3: Verify Project Location

Ensure the project files are in:
```
C:\xampp\htdocs\ludo-d\
```

Required files in this directory:
```
index.php
LudoClass.php
ludoProcess.php
README.md
css/
  └── style.css
js/
  └── ludo.js
img/
  └── (any image assets)
```

## Project Structure

```
ludo-d/
├── index.php              # Main game interface and board layout
├── LudoClass.php          # Core game logic class
├── ludoProcess.php        # AJAX request handler
├── README.md              # This file
├── css/
│   └── style.css          # Game styling and board CSS
├── js/
│   └── ludo.js            # Frontend game logic and interactions
└── img/                   # Image assets directory
```

### File Descriptions

- **index.php**: Main entry point that renders the game board and UI. Contains HTML structure with 15x15 grid boxes and player position selector table.

- **LudoClass.php**: Core PHP class that manages:
  - Game board configuration
  - Player positions and movements
  - Game session state
  - Safe positions and home areas
  - Movement paths for each player

- **ludoProcess.php**: AJAX request handler that processes:
  - Dice rolls
  - Piece movements
  - Game refresh/reset
  - Turn management

- **ludo.js**: Frontend JavaScript that handles:
  - DOM interactions
  - AJAX communication with PHP backend
  - Visual updates
  - User input validation

- **style.css**: Game styling including:
  - Board grid layout
  - Player area colors
  - Piece positioning
  - Responsive design

## How to Run

### Method 1: Using XAMPP (Recommended)

1. Start XAMPP Control Panel
2. Ensure Apache is running
3. Open your browser and navigate to:
   ```
   http://localhost/ludo-d
   ```
   Or
   ```
   http://127.0.0.1/ludo-d
   ```

### Method 2: Using PHP Built-in Server

```bash
# Navigate to project directory
cd C:\xampp\htdocs\ludo-d

# Start PHP server on port 8000
php -S localhost:8000

# Open in browser
http://localhost:8000
```

### Method 3: Using XAMPP Alternative Port

If port 80 is busy, configure Apache to use a different port (e.g., 8080) in XAMPP settings, then access:
```
http://localhost:8080/ludo-d
```

## How to Play

### Game Start
1. Open the game in your browser
2. All 4 players (Red, Blue, Yellow, Green) start with pieces in their home areas
3. Click the **"Click Dice to Roll"** button to start the first turn

### Gameplay

**Turn Structure:**
1. Roll the dice by clicking the **"Click Dice to Roll"** button
2. The dice result appears below the button
3. Based on your roll, select which piece to move from the selection table below
4. Click on the piece position number (1, 2, 3, or 4) in your color row
5. Your piece will move accordingly on the board

**Piece Movement:**
- You can only bring a piece out of home with a **roll of 6**
- A roll of 6 gives you another chance to roll again
- Regular moves advance pieces by the dice number
- Pieces move in a circular path around the board
- Safe positions are highlighted and protect your pieces from capture

**Capturing:**
- If your piece lands on an opponent's piece (on non-safe squares), that piece is captured
- Captured pieces return to their home area
- Safe positions prevent captures

**Winning:**
- First player to move all 4 pieces to their home area wins
- The game tracks which pieces have reached home

### Ending Game
- Click **"Refresh the whole game"** button to end the current game and start fresh
- You'll be prompted for confirmation

## Game Rules

1. **Dice Roll**: Rolling a 6 allows you to bring a piece out and roll again
2. **Movement**: Pieces move clockwise around the board based on dice rolls
3. **Capture**: Landing on opponent's piece (non-safe area) sends them home
4. **Safe Positions**: Specific squares marked as safe prevent captures
5. **Home Zone**: Each player has a private home zone (colored area)
6. **Winning**: First to get all pieces home wins

## Features

✨ **Modern UI**
- Beautiful game board with 15x15 grid
- Color-coded player areas
- Interactive dice rolling animation
- Real-time piece position updates

🎮 **Game Features**
- 4-player simultaneous gameplay
- Turn-based system with automatic player rotation
- Piece capture and home area management
- Safe position protection
- Session-based state management

🎨 **Design**
- Responsive layout
- Professional styling
- SweetAlert2 notifications for user interactions
- Smooth animations

## Technologies Used

### Backend
- **PHP 5.6+**: Server-side game logic and session management
- **Sessions**: Persist game state across requests

### Frontend
- **HTML5**: Page structure and semantic markup
- **CSS3**: Game board styling and layout
- **JavaScript (ES5+)**: DOM manipulation and game interactions
- **jQuery 3.2.1**: AJAX requests and DOM utilities

### UI Library
- **SweetAlert2**: Modern, beautiful alert dialogs

### Server
- **Apache**: Web server (via XAMPP)

## Browser Support

| Browser | Support | Version |
|---------|---------|---------|
| Chrome  | ✅ Yes  | Latest  |
| Firefox | ✅ Yes  | Latest  |
| Safari  | ✅ Yes  | Latest  |
| Edge    | ✅ Yes  | Latest  |
| IE 11   | ⚠️ Partial | May have compatibility issues |

**Recommended**: Chrome or Firefox for best experience

## Troubleshooting

### Issue: "Page Not Found" Error (404)

**Solution:**
1. Verify Apache is running in XAMPP Control Panel
2. Check the URL is correct: `http://localhost/ludo-d`
3. Ensure project folder is named `ludo-d` (case-sensitive)
4. Check project is in `C:\xampp\htdocs\ludo-d\`

### Issue: AJAX Requests Failing (Network Error)

**Solution:**
1. Verify Apache is running
2. Check browser console for error messages (F12)
3. Ensure `ludoProcess.php` exists in project root
4. Check the AJAX URL path in `ludo.js` matches your setup
5. Clear browser cache (Ctrl+Shift+Delete)

### Issue: PHP Errors in Browser

**Solution:**
1. Check PHP error logs in XAMPP
2. Enable error reporting in PHP (php.ini)
3. Verify all required files exist
4. Check for syntax errors in PHP files

### Issue: Styles Not Loading

**Solution:**
1. Verify `css/style.css` exists
2. Clear browser cache
3. Check browser console for CSS loading errors
4. Ensure file paths are correct

### Issue: JavaScript Not Working

**Solution:**
1. Verify `js/ludo.js` exists
2. Check jQuery is loading from CDN (Network tab in F12)
3. Verify browser supports ES5+ JavaScript
4. Clear cache and refresh page (Ctrl+Shift+R)

### Issue: Pieces Not Moving After Roll

**Solution:**
1. Ensure game state is active (not disabled)
2. Only pieces that can legally move appear as options
3. Try rolling again for a different result
4. Refresh the game and try again

## Development Notes

### Adding Features

To modify or extend the game:

1. **Game Logic**: Edit `LudoClass.php`
2. **Frontend Interactions**: Edit `js/ludo.js`
3. **AJAX Handlers**: Edit `ludoProcess.php`
4. **Styling**: Edit `css/style.css`
5. **Layout**: Edit `index.php`

### Session Variables

Key session variables used in the game:
- `$_SESSION['turn']`: Current player turn (0-3)
- `$_SESSION['last_result']`: Last dice roll value
- Position tracking for each piece of each player
- Player-specific home areas and safe positions

## Performance Considerations

- The game uses session-based storage (not database)
- Multiple simultaneous games can be played in different browser tabs
- AJAX reduces page reloads for better performance
- Optimized CSS and JavaScript for modern browsers

## License

This project is created by Dhrumi. Use and modify as needed.

## Support

For issues or questions:
1. Check the Troubleshooting section above
2. Review the code comments
3. Check browser console (F12) for errors
4. Verify XAMPP server is properly configured

---

**Enjoy the game! 🎲🎮**