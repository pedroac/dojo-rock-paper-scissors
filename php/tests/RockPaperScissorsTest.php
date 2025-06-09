<?php

use TwentyFiveFriday\RockPaperScissors;

it('rock beats scissors', function () {
    $game = new RockPaperScissors('rock scissors');
    $result = $game->play();

    expect($result)->toBe('Player 1 wins: rock beats scissors');
});

it('paper beats rock', function () {
    $game = new RockPaperScissors('paper rock');
    $result = $game->play();

    expect($result)->toBe('Player 1 wins: paper beats rock');
});

it('scissors beats paper', function () {
    $game = new RockPaperScissors('scissors paper');
    $result = $game->play();

    expect($result)->toBe('Player 1 wins: scissors beats paper');
});

it('player 2 wins', function () {
    $game = new RockPaperScissors('rock paper');
    $result = $game->play();

    expect($result)->toBe('Player 2 wins: paper beats rock');
});

it('draw', function () {
    $game = new RockPaperScissors('scissors scissors');
    $result = $game->play();

    expect($result)->toBe('Draw');
});