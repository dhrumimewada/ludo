# Game Assumptions & Rules

This document outlines the key assumptions and rules implemented in this Ludo game based on the code structure.

## Player Setup

- **Number of Players**: 4 fixed players (Red, Blue, Yellow, Green)
- **Pieces per Player**: 4 pieces per player (total 16 pieces on board)
- **Player Order**: Red → Blue → Yellow → Green (in rotation)
- **Player Colors**:
  - Red (R)
  - Blue (B)
  - Yellow (Y)
  - Green (G)

## Board Configuration

- **Board Dimensions**: 15x15 grid (225 squares total)
- **Board Representation**: Boxes identified by coordinates (e.g., '0105' = X coordinate 01, Y coordinate 05)
- **Total Playable Boxes**: Not all 225 boxes are playable; many are excluded as per `$noNeedBoxes`

## Home Areas (Private Player Zones)

Each player has a dedicated home area for their pieces:

- **Red Home Area**: Boxes `['0208', '0308', '0408', '0508', '0608', '0708']`
- **Blue Home Area**: Boxes `['0809', '0810', '0811', '0812', '0813', '0814']`
- **Yellow Home Area**: Boxes `['0908', '1008', '1108', '1208', '1308', '1408']`
- **Green Home Area**: Boxes `['0802', '0803', '0804', '0805', '0806', '0807']`

## Starting Positions

Each player's pieces start at their first position:

- **Red First Position**: `'0105'`
- **Blue First Position**: `'0515'`
- **Yellow First Position**: `'1511'`
- **Green First Position**: `'1101'`

## Movement System

### Movement Paths

Each player has a predefined circular movement path consisting of 52+ positions:

- **Red Path**: 52 positions ending at `-1` (home)
- **Blue Path**: 52 positions ending at `-1` (home)
- **Yellow Path**: 52 positions ending at `-1` (home)
- **Green Path**: 52 positions ending at `-1` (home)

All paths are unique and don't overlap in the shared board areas, ensuring each player has their own route.

### Movement Rules

- **Dice Roll Range**: 1-6 (standard six-sided die)
- **Bringing Piece Out of Home**: Only possible by rolling a **6**
- **Extra Turn on 6**: Rolling a 6 grants an additional turn/roll
- **Consecutive Turns**: A player can roll multiple times in a row if they keep rolling 6
- **Turn Limit After 6**: After getting a 6, if next roll is not 6, turn passes to next player (unless rolling again on same 6)

### Movement Distance

- Pieces move forward by the exact number on the dice
- No overshoot: If a piece can't move the exact amount, it doesn't move
- Only pieces that can legally move are selectable

## Safe Positions

Certain positions on the board are designated as "safe" and prevent piece captures:

**Safe Positions**: `['0501', '1001', '1405', '1505', '1510', '1115', '0615', '0211']`

- A piece on a safe position **cannot be captured**
- Even if multiple pieces land on a safe square, all are protected
- Safe squares are typically distributed around the board

## Piece Capture Rules

### Capture Mechanics

- When an opponent's piece lands on the same square as your piece
- **Only on non-safe squares**: Pieces on safe positions are protected
- Captured piece returns to the player's home area (empty position)

### Capture Handling

- If a non-safe square has enemy pieces, the enemies are removed and sent back to home
- Only pieces of the attacking player's color survive on the square
- Multiple pieces of same color can occupy one square (comma-separated in display)

## Home Zone (Winning Area)

- **Home Destination**: Represented as position `-1` in the movement arrays
- **Winning Condition**: All 4 pieces of a player reach home (position `-1`)
- **First to Win**: First player to get all pieces home wins the game
- **No Board Position for Home**: Home is not a physical board square; it's the final destination

## Session State Management

### Session Variables Used

The game uses PHP sessions to maintain game state:

- `$_SESSION['turn']`: Current player's turn (0 = Red, 1 = Blue, 2 = Yellow, 3 = Green)
- `$_SESSION['last_result']`: Last dice roll value (determines if extra turn given)
- `$_SESSION['redpieceNotInGame']`: Red pieces currently in home
- `$_SESSION['bluepieceNotInGame']`: Blue pieces currently in home
- `$_SESSION['yellowpieceNotInGame']`: Yellow pieces currently in home
- `$_SESSION['greenpieceNotInGame']`: Green pieces currently in home
- Individual piece positions (not explicitly named, inferred from selection)

### Session Persistence

- Game state persists across page loads using PHP sessions
- Each browser session maintains its own independent game
- Session data is server-side and doesn't transfer between browsers

## Turn System

### Turn Progression

1. Player rolls dice
2. System determines which player gets the turn
3. Player selects a piece to move
4. System validates move and updates board
5. If rolled 6: same player rolls again
6. If didn't roll 6: turn passes to next player in rotation

### Automatic Turn Skipping

- If a player has no legal moves (all pieces stuck or at home), turn automatically passes
- No penalty for skipped turns

## Move Validation

### Valid Moves

- Piece can only move if there's a legal path forward
- Number of squares equals the dice result (exact match, no partial moves)
- Cannot move a piece beyond home (no wraparound)

### Invalid Moves

- Moving a piece that can't reach the target distance
- Attempting to move when it's not your turn (blocked by UI)
- Moving a piece that's already reached home

## Game Initialization

### Fresh Game Start

- All pieces start in home areas
- No piece has moved yet
- First player is always Red (index 0)
- Initial dice roll is 0
- No pieces are "in game" until a 6 is rolled

### Game Reset/Refresh

- **Refresh Action**: Clears all game state
- **Session Reset**: All session variables reinitialized
- **Board Clear**: All pieces return to starting positions
- **Turn Reset**: Red starts again

## Visual Representation

### Piece Display

- Pieces shown as uppercase letters: R, B, Y, G
- Multiple pieces on one square: Comma-separated (e.g., "R, B, Y")
- Empty squares: No display
- Position tables show piece numbers (1, 2, 3, 4) for selection

### Board Display

- 15x15 grid of clickable boxes
- Boxes styled with player colors for home areas
- Safe positions have distinct styling
- Current piece positions updated via AJAX

## Data Transmission

### AJAX Communication

- Client sends JSON-encoded action objects
- Server responds with JSON or plain text
- Response format varies by action:
  - Dice Roll: Returns dice number
  - Move: Returns JSON with position and captured pieces, or error message
  - Refresh: Reloads page

## Error Handling Assumptions

- Invalid moves show error messages via SweetAlert2
- Server validates all moves (server-side validation is authoritative)
- Client trust: Frontend trusts server responses
- No move is applied without server confirmation

## Game End Conditions

- **Win Condition**: One player gets all pieces to home first
- **Game Continues**: Other players can continue playing
- **Explicit End**: Player can manually refresh to end game immediately
- **No Draw**: Game continues until someone wins (if players choose to keep playing)

## Piece Selection Assumptions

- Players select pieces from the selection table below the board
- Only valid/legal moves are enabled for selection
- Selecting a piece automatically triggers the move
- All pieces of a player are always visible (even those at home)

## Technical Assumptions

- **Single Browser Instance**: Designed for one game per browser window
- **No Authentication**: No user login or player identification
- **No Database**: All state stored in PHP sessions (volatile)
- **Stateless Movements**: Each move is independent; history not tracked
- **No Undo**: Moves are permanent once made
- **Real-time Updates**: AJAX used for live board updates

---

**Note**: These assumptions define how the game logic is implemented. Modifications to any of these would require code changes in `LudoClass.php`, `ludoProcess.php`, and/or `js/ludo.js`.
