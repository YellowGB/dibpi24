function battle(): string {
    return ((a: number, b: number) => (a === b ? "Draw" : a > b ? "Player 1 wins" : "Player 2 wins") + ": " + (a <= 10 ? a : a === 11 ? "Jack" : a === 12 ? "Queen" : a === 13 ? "King" : "Ace") + " vs " + (b <= 10 ? b : b === 11 ? "Jack" : b === 12 ? "Queen" : b === 13 ? "King" : "Ace"))(Math.floor(Math.random() * 13) + 2, Math.floor(Math.random() * 13) + 2);
}

console.log(battle());
console.log(battle());
console.log(battle());
