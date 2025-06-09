# Rock, Paper, Scissors (Resolution)

# Original

Rock, paper, scissors is a known game where N people make symbols with their hands at the same time to try to beat one another according to the following rules:

1. Rock beats Scissors
2. Scissors beats Paper
3. Paper beats Rock

## Input

```markdown
"rock paper"
```

## Output

```markdown
"Player 2 wins: paper beats rock"
```

## Constraints

- Driver + Co-pilot switching every 3 minutes
- Do not use “else”.
- No more than 2 parameters per method.

## Extra

- Scale to more than 2 players keeping the constraints.

# Solution

I used a map that sets which one beats the other.
```
winnerLoserMap
+--- - beats -> ------+
| rock     | scissors |
| paper    | rock     |
| scissors | paper    |
+---------------------+
```

If the first player's move is the key in the map and the second player's move matches the value, then the first player wins.

If the second player's move is the key in the map and the first player's move matches the value, then the first player wins.

Otherwise, both moves are the same, and there was a draw, assuming the input validation passed.
