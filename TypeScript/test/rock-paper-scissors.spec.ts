import { RockPaperScissors } from '@/rock-paper-scissors';

describe('Rock, Paper, Scissors Game Unit Tests', () => {
  it('rock beats scissors', () => {
    const game = new RockPaperScissors("rock scissors");
    expect(game.play()).toEqual("Player 1 wins: rock beats scissors");
  });

  it('scissors beats paper', () => {
    const game = new RockPaperScissors("scissors paper");
    expect(game.play()).toEqual("Player 1 wins: scissors beats paper");
  });

  it('paper beats rock', () => {
    const game = new RockPaperScissors("paper rock");
    expect(game.play()).toEqual("Player 1 wins: paper beats rock");
  });

  it('player 2 wins', () => {
    const game = new RockPaperScissors("rock paper");
    expect(game.play()).toEqual("Player 2 wins: paper beats rock");
  });

  it('draw', () => {
    const game = new RockPaperScissors("rock rock");
    expect(game.play()).toEqual("Draw");
  });
});
