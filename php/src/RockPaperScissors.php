<?php

namespace TwentyFiveFriday;

use Exception;

class RockPaperScissors
{
    static private array $winnerLoserMap = [
        'rock' => 'scissors',
        'paper' => 'rock',
        'scissors' => 'paper',  
    ];

    public function __construct(private string $input) {}
    
    public function play(): string {
        $input = strtolower($this->input);
        preg_match_all('/[^\s]+/', $input, $matches);
        $choices = $matches[0] ?? [];
        if (count($choices) !== 2) {
            throw new Exception("Invalid input. Please provide two choices.");
        }
        unset($matches);

        $player1 = $choices[0];
        $player2 = $choices[1];
        if (!array_key_exists($player1, self::$winnerLoserMap) || !array_key_exists($player2, self::$winnerLoserMap)) {
            throw new Exception("Invalid choice. Valid choices are: " . implode(', ', array_keys(self::$winnerLoserMap)));
        }

        if (self::$winnerLoserMap[$player1] === $player2) {
            return "Player 1 wins: {$player1} beats {$player2}";
        }
        if (self::$winnerLoserMap[$player2] === $player1) {
            return "Player 2 wins: {$player2} beats {$player1}";
        }

        return 'Draw';
    }
}
