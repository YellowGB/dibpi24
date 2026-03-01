import random

def battle():
    return (lambda a, b: ("Draw" if a == b else "Player 1 wins" if a > b else "Player 2 wins") + ": " + (str(a) if a <= 10 else "Jack" if a == 11 else "Queen" if a == 12 else "King" if a == 13 else "Ace") + " vs " + (str(b) if b <= 10 else "Jack" if b == 11 else "Queen" if b == 12 else "King" if b == 13 else "Ace"))(random.randint(2, 14), random.randint(2, 14))

print(battle())
print(battle())
print(battle())
