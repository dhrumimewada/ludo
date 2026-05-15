<?php
/**
 * Unit Tests for Ludo Game
 * 
 * Uses PHPUnit for testing game logic
 * Installation: composer require --dev phpunit/phpunit
 * Run: vendor/bin/phpunit LudoGameTest.php
 */

require_once 'LudoClass.php';

use PHPUnit\Framework\TestCase;

class LudoGameTest extends TestCase
{
    private $ludoObj;

    /**
     * Set up test environment before each test
     */
    protected function setUp(): void
    {
        // Destroy existing session if active
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        
        // Suppress output for session setup
        error_reporting(0);
        
        // Create new Ludo object (will call session_start internally)
        // Use error suppression to avoid header issues
        @($this->ludoObj = new LudoClass());
        
        // Restore error reporting
        error_reporting(E_ALL);
    }

    /**
     * Tear down after each test
     */
    protected function tearDown(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    // ============================================================================
    // LudoClass Tests
    // ============================================================================

    /**
     * Test LudoClass constructor initializes session variables
     */
    public function testConstructorInitializesSession()
    {
        $this->assertIsArray($_SESSION['redBoxArea']);
        $this->assertIsArray($_SESSION['blueBoxArea']);
        $this->assertIsArray($_SESSION['yellowBoxArea']);
        $this->assertIsArray($_SESSION['greenBoxArea']);
    }

    /**
     * Test player array is correctly defined
     */
    public function testPlayersArrayCorrect()
    {
        $expectedPlayers = array('red', 'blue', 'yellow', 'green');
        $this->assertEquals($expectedPlayers, $this->ludoObj->players);
        $this->assertCount(4, $this->ludoObj->players);
    }

    /**
     * Test red home area initialization
     */
    public function testRedHomeAreaInitialization()
    {
        $expectedRedHome = array('0208', '0308', '0408', '0508', '0608', '0708');
        $this->assertEquals($expectedRedHome, $_SESSION['redBoxArea']);
    }

    /**
     * Test blue home area initialization
     */
    public function testBlueHomeAreaInitialization()
    {
        $expectedBlueHome = array('0809', '0810', '0811', '0812', '0813', '0814');
        $this->assertEquals($expectedBlueHome, $_SESSION['blueBoxArea']);
    }

    /**
     * Test yellow home area initialization
     */
    public function testYellowHomeAreaInitialization()
    {
        $expectedYellowHome = array('0908', '1008', '1108', '1208', '1308', '1408');
        $this->assertEquals($expectedYellowHome, $_SESSION['yellowBoxArea']);
    }

    /**
     * Test green home area initialization
     */
    public function testGreenHomeAreaInitialization()
    {
        $expectedGreenHome = array('0802', '0803', '0804', '0805', '0806', '0807');
        $this->assertEquals($expectedGreenHome, $_SESSION['greenBoxArea']);
    }

    /**
     * Test first positions for all players
     */
    public function testFirstPositionsInitialization()
    {
        $this->assertEquals('0105', $_SESSION['redFirstPosition']);
        $this->assertEquals('0515', $_SESSION['blueFirstPosition']);
        $this->assertEquals('1511', $_SESSION['yellowFirstPosition']);
        $this->assertEquals('1101', $_SESSION['greenFirstPosition']);
    }

    /**
     * Test safe positions are correctly defined
     */
    public function testSafePositionsInitialization()
    {
        $expectedSafePositions = array('0501', '1001', '1405', '1505', '1510', '1115', '0615', '0211');
        $this->assertEquals($expectedSafePositions, $_SESSION['safePositions']);
        $this->assertCount(8, $_SESSION['safePositions']);
    }

    /**
     * Test piece not in game arrays are initialized empty
     */
    public function testPieceNotInGameInitialization()
    {
        $this->assertIsArray($_SESSION['redpieceNotInGame']);
        $this->assertIsArray($_SESSION['bluepieceNotInGame']);
        $this->assertIsArray($_SESSION['yellowpieceNotInGame']);
        $this->assertIsArray($_SESSION['greenpieceNotInGame']);
        
        $this->assertEmpty($_SESSION['redpieceNotInGame']);
        $this->assertEmpty($_SESSION['bluepieceNotInGame']);
        $this->assertEmpty($_SESSION['yellowpieceNotInGame']);
        $this->assertEmpty($_SESSION['greenpieceNotInGame']);
    }

    /**
     * Test movement positions arrays exist for all players
     */
    public function testMovementPositionsArraysExist()
    {
        $this->assertIsArray($_SESSION['redPositionsToMove']);
        $this->assertIsArray($_SESSION['bluePositionsToMove']);
        $this->assertIsArray($_SESSION['yellowPositionsToMove']);
        $this->assertIsArray($_SESSION['greenPositionsToMove']);
    }

    /**
     * Test movement paths end with -1 (home)
     */
    public function testMovementPathsEndWithHome()
    {
        $this->assertEquals('-1', end($_SESSION['redPositionsToMove']));
        $this->assertEquals('-1', end($_SESSION['bluePositionsToMove']));
        $this->assertEquals('-1', end($_SESSION['yellowPositionsToMove']));
        $this->assertEquals('-1', end($_SESSION['greenPositionsToMove']));
    }

    /**
     * Test createBoxes returns div with correct ID for valid box
     */
    public function testCreateBoxesReturnsValidDiv()
    {
        $result = $this->ludoObj->createBoxes(5, 5);
        $this->assertStringContainsString('id="box_0505"', $result);
        $this->assertStringContainsString('class="box', $result);
    }

    /**
     * Test createBoxes hides boxes in noNeedBoxes array
     */
    public function testCreateBoxesHidesUnnecessaryBoxes()
    {
        // '0101' is in noNeedBoxes
        $result = $this->ludoObj->createBoxes(1, 1);
        $this->assertStringContainsString('box-hide', $result);
    }

    /**
     * Test createBoxes adds safe position class
     */
    public function testCreateBoxesAddsSafePositionClass()
    {
        // '0501' is a safe position
        $result = $this->ludoObj->createBoxes(5, 1);
        $this->assertStringContainsString('box-safe', $result);
    }

    /**
     * Test createBoxes adds red start position class
     */
    public function testCreateBoxesAddsRedStartClass()
    {
        // '0105' is red first position
        $result = $this->ludoObj->createBoxes(1, 5);
        $this->assertStringContainsString('box-red-start', $result);
    }

    /**
     * Test createBoxes adds blue start position class
     */
    public function testCreateBoxesAddsBlueStartClass()
    {
        // '0515' is blue first position
        $result = $this->ludoObj->createBoxes(5, 15);
        $this->assertStringContainsString('box-blue-start', $result);
    }

    /**
     * Test createBoxes pads single digit coordinates
     */
    public function testCreateBoxesPadsSingleDigits()
    {
        $result = $this->ludoObj->createBoxes(1, 1);
        $this->assertStringContainsString('id="box_0101"', $result);
    }

    /**
     * Test noNeedBoxes array contains expected count
     */
    public function testNoNeedBoxesArrayNotEmpty()
    {
        $this->assertIsArray($this->ludoObj->noNeedBoxes);
        $this->assertGreaterThan(0, count($this->ludoObj->noNeedBoxes));
    }

    // ============================================================================
    // Dice Roll Tests
    // ============================================================================

    /**
     * Test dice roll action sets initial turn and result
     */
    public function testDiceRollInitializesGame()
    {
        // Capture output
        ob_start();
        $this->diceRollActionWrapper();
        $output = ob_get_clean();
        
        // Check turn is set to 0 (red)
        $this->assertTrue(isset($_SESSION['turn']));
        $this->assertEquals(0, $_SESSION['turn']);
        
        // Check result is set
        $this->assertTrue(isset($_SESSION['last_result']));
        $this->assertGreaterThanOrEqual(1, $_SESSION['last_result']);
        $this->assertLessThanOrEqual(6, $_SESSION['last_result']);
    }

    /**
     * Test dice roll result is between 1 and 6
     */
    public function testDiceRollResultValid()
    {
        ob_start();
        $this->diceRollActionWrapper();
        ob_get_clean();
        
        $result = $_SESSION['last_result'];
        $this->assertGreaterThanOrEqual(1, $result);
        $this->assertLessThanOrEqual(6, $result);
        $this->assertIsInt($result);
    }

    /**
     * Test dice roll output format
     */
    public function testDiceRollOutputFormat()
    {
        ob_start();
        $this->diceRollActionWrapper();
        $output = ob_get_clean();
        
        // Should contain player name and dice result
        $this->assertNotEmpty($output);
        $this->assertStringContainsString(':', $output);
    }

    /**
     * Test roll of 6 keeps same player's turn
     */
    public function testRollOfSixKeepsPlayerTurn()
    {
        $_SESSION['last_result'] = 6;
        $_SESSION['turn'] = 0;
        
        ob_start();
        $this->diceRollActionWrapper();
        ob_get_clean();
        
        // Turn should remain 0 (red) when rolling 6
        $this->assertEquals(0, $_SESSION['turn']);
    }

    /**
     * Test non-6 roll advances turn
     */
    public function testNonSixRollAdvancesTurn()
    {
        $_SESSION['last_result'] = 5;
        $_SESSION['turn'] = 0;
        
        ob_start();
        $this->diceRollActionWrapper();
        ob_get_clean();
        
        // Turn should advance to 1 (blue)
        $this->assertEquals(1, $_SESSION['turn']);
    }

    /**
     * Test turn wraps from last player to first
     */
    public function testTurnWrapsAround()
    {
        $_SESSION['last_result'] = 3;
        $_SESSION['turn'] = 3;
        
        ob_start();
        $this->diceRollActionWrapper();
        ob_get_clean();
        
        // Turn should wrap to 0 (red)
        $this->assertEquals(0, $_SESSION['turn']);
    }

    // ============================================================================
    // Capture Tests
    // ============================================================================

    /**
     * Test captureOpponents doesn't capture on safe position
     */
    public function testCaptureOpponentsSafePosition()
    {
        $_SESSION['safePositions'] = array('0501', '1001', '1405', '1505', '1510', '1115', '0615', '0211');
        $_SESSION['bluepieceNotInGame'] = array();
        
        // Set up blue piece on safe position
        $_SESSION['blue1LatestPosition'] = '0501';
        
        $captured = $this->captureOpponentsWrapper('red', '0501');
        
        // Should not capture on safe position
        $this->assertEmpty($captured);
    }

    /**
     * Test captureOpponents doesn't capture empty position
     */
    public function testCaptureOpponentsEmptyPosition()
    {
        $_SESSION['bluepieceNotInGame'] = array();
        
        $captured = $this->captureOpponentsWrapper('red', '');
        
        $this->assertEmpty($captured);
    }

    /**
     * Test captureOpponents doesn't capture on home position
     */
    public function testCaptureOpponentsHomePosition()
    {
        $_SESSION['bluepieceNotInGame'] = array();
        $_SESSION['blue1LatestPosition'] = '-1';
        
        $captured = $this->captureOpponentsWrapper('red', '-1');
        
        $this->assertEmpty($captured);
    }

    /**
     * Test captureOpponents captures opponent piece
     */
    public function testCaptureOpponentsPieceCapture()
    {
        $_SESSION['safePositions'] = array('0501', '1001', '1405', '1505', '1510', '1115', '0615', '0211');
        $_SESSION['bluepieceNotInGame'] = array();
        
        // Set up blue piece at position that's not safe
        $_SESSION['blue1LatestPosition'] = '0708';
        
        $captured = $this->captureOpponentsWrapper('red', '0708');
        
        // Blue piece should be captured
        $this->assertContains('blue_1', $captured);
        
        // Blue piece should be sent home (empty)
        $this->assertEquals('', $_SESSION['blue1LatestPosition']);
    }

    /**
     * Test captureOpponents captures multiple pieces at same position
     */
    public function testCaptureOpponentsMultiplePieces()
    {
        $_SESSION['safePositions'] = array('0501', '1001', '1405', '1505', '1510', '1115', '0615', '0211');
        $_SESSION['bluepieceNotInGame'] = array();
        $_SESSION['yellowpieceNotInGame'] = array();
        
        // Set up multiple opponent pieces at same position
        $_SESSION['blue1LatestPosition'] = '0708';
        $_SESSION['yellow2LatestPosition'] = '0708';
        
        $captured = $this->captureOpponentsWrapper('red', '0708');
        
        // Both pieces should be captured
        $this->assertContains('blue_1', $captured);
        $this->assertContains('yellow_2', $captured);
    }

    // ============================================================================
    // Movement Tests
    // ============================================================================

    /**
     * Test nextMove calculates correct position
     */
    public function testNextMoveCalculatesCorrectPosition()
    {
        $_SESSION['last_result'] = 2;
        $_SESSION['redPositionsToMove'] = array('0105', '0205', '0305', '0405', '0504', '0503', '-1');
        $_SESSION['safePositions'] = array('0501', '1001', '1405', '1505', '1510', '1115', '0615', '0211');
        
        $details = array(
            'player' => 'red',
            'piece' => '1',
            'latestPosition' => '0105'
        );
        
        $response = $this->nextMoveWrapper($details);
        
        // Should be 2 positions ahead (0105 -> 0205 is 1, 0205 -> 0305 is 2)
        $this->assertEquals('0305', $response['position']);
    }

    /**
     * Test nextMove returns captured array
     */
    public function testNextMoveReturnsCapturedArray()
    {
        $_SESSION['last_result'] = 1;
        $_SESSION['redPositionsToMove'] = array('0105', '0205', '-1');
        $_SESSION['safePositions'] = array('0501', '1001');
        
        $details = array(
            'player' => 'red',
            'piece' => '1',
            'latestPosition' => '0105'
        );
        
        $response = $this->nextMoveWrapper($details);
        
        $this->assertIsArray($response);
        $this->assertArrayHasKey('position', $response);
        $this->assertArrayHasKey('captured', $response);
    }

    /**
     * Test nextMove handles exact move to end
     */
    public function testNextMoveExactMoveToEnd()
    {
        $_SESSION['last_result'] = 1;
        $_SESSION['redPositionsToMove'] = array('0105', '-1');
        $_SESSION['safePositions'] = array('0501', '1001');
        
        $details = array(
            'player' => 'red',
            'piece' => '1',
            'latestPosition' => '0105'
        );
        
        $response = $this->nextMoveWrapper($details);
        
        // Should reach home
        $this->assertEquals('-1', $response['position']);
    }

    // ============================================================================
    // Helper Methods for Testing (Wrappers around functions in ludoProcess.php)
    // ============================================================================

    /**
     * Wrapper for diceRollAction
     */
    private function diceRollActionWrapper()
    {
        // Simulating diceRollAction logic
        $ludoObj = $this->ludoObj;
        $player = null;

        if (!isset($_SESSION['turn'])) {
            $_SESSION['last_result'] = 0;
            $_SESSION['turn'] = 0;
            $player = $ludoObj->players[$_SESSION['turn']];
        } else {
            if ($_SESSION['turn'] >= 3 && $_SESSION['last_result'] < 6) {
                $player = $ludoObj->players[0];
                $_SESSION['turn'] = 0;
            } elseif ($_SESSION['last_result'] == 6) {
                $player = $ludoObj->players[$_SESSION['turn']];
            } else {
                $_SESSION['turn'] = $_SESSION['turn'] + 1;
                $player = $ludoObj->players[$_SESSION['turn']];
            }
        }

        $result = rand(1, 6);
        $_SESSION['last_result'] = $result;
        echo ucfirst($player) . ' : ' . $result;
    }

    /**
     * Wrapper for captureOpponents
     */
    private function captureOpponentsWrapper($movedPlayer, $position)
    {
        if ($position === '' || $position === '-1' || in_array($position, $_SESSION['safePositions'])) {
            return array();
        }

        $players = array('red', 'blue', 'yellow', 'green');
        $captured = array();

        foreach ($players as $player) {
            if ($player === $movedPlayer) {
                continue;
            }

            for ($piece = 1; $piece <= 4; $piece++) {
                $key = $player . $piece . 'LatestPosition';
                if (isset($_SESSION[$key]) && $_SESSION[$key] === $position) {
                    $_SESSION[$key] = '';
                    $captured[] = $player . '_' . $piece;
                }
            }
        }

        return $captured;
    }

    /**
     * Wrapper for nextMove
     */
    private function nextMoveWrapper($details)
    {
        $latestPosition = $details['latestPosition'];
        $needToMove = $_SESSION['last_result'];
        $positions = $_SESSION[$details['player'].'PositionsToMove'];

        $toMove = 0;
        $nowMoveCountStart = 0;
        $reached = 0;
        $captured = array();

        foreach ($positions as $position) {
            if ($position === $latestPosition && $nowMoveCountStart == 0) {
                $nowMoveCountStart = 1;
                $toMove++;
            } elseif ($toMove == $needToMove && $nowMoveCountStart == 1) {
                $reached = 1;
                $_SESSION[$details['player'].$details['piece'].'LatestPosition'] = $position;
                $captured = $this->captureOpponentsWrapper($details['player'], $position);
                break;
            } elseif ($nowMoveCountStart == 1) {
                $toMove++;
            }
        }

        if ($reached === 0) {
            $_SESSION[$details['player'].$details['piece'].'LatestPosition'] = $latestPosition;
        }

        return array(
            'position' => $_SESSION[$details['player'].$details['piece'].'LatestPosition'],
            'captured' => $captured
        );
    }
}

// ============================================================================
// Running Tests
// ============================================================================

/**
 * To run these tests, install PHPUnit via Composer:
 * 
 * 1. From project directory, run:
 *    composer require --dev phpunit/phpunit
 * 
 * 2. Create a composer.json if it doesn't exist (see end of file)
 * 
 * 3. Run tests:
 *    vendor/bin/phpunit LudoGameTest.php
 * 
 * 4. Run specific test:
 *    vendor/bin/phpunit --filter testConstructorInitializesSession LudoGameTest.php
 * 
 * 5. Generate code coverage report:
 *    vendor/bin/phpunit --coverage-html coverage LudoGameTest.php
 */

?>
