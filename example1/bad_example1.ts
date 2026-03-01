function calc(a: number, b: number, c: number): number[] {
    const r = b / 12 / 100;
    const n = c * 12;
    const x = Math.pow(1 + r, n);
    const res = a * (r * x) / (x - 1);
    const t = res * n;
    const d = t - a;
    return [res, t, d];
}

const vals = calc(200000, 3.5, 25);
console.log(vals[0]);
console.log(vals[1]);
console.log(vals[2]);
