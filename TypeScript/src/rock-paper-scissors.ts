export class RockPaperScissors {
  private readonly winnerLoserMap = {
    rock: 'scissors',
    paper: 'rock',
    scissors: 'paper',
  };

  constructor(private readonly input: string) {}

  play() {
    const matched = this.input.match(/(\w+)/g)
    if (matched === null || matched.length < 2) {
      throw 'Invalid input';
    }
    const [player1, player2] = matched.slice(0, 2).map(p => p.toLowerCase());
    if (!this.winnerLoserMap[player1] || !this.winnerLoserMap[player2]) {
      throw 'Invalid choice. Valid choices are: ' + Object.keys(this.winnerLoserMap).join(', ');
    }

    if (player1 === player2) {
      return 'Draw';
    }

    if (this.winnerLoserMap[player1] === player2) {
      return `Player 1 wins: ${player1} beats ${player2}`;
    }

    if (this.winnerLoserMap[player2] === player1) {
      return `Player 2 wins: ${player2} beats ${player1}`;
    }

    return 'Invalid input';
  }
}
