function prc(sg: number[], wg: number[]): [number, string, boolean] {
    let tw = 0;
    let ts = 0;
    for (let i = 0; i < sg.length; i++) {
        ts += sg[i] * wg[i];
        tw += wg[i];
    }
    const fg = ts / tw;
    const thr = 10;
    let lt = "";
    if (fg >= 16) {
        lt = "A";
    } else if (fg >= 14) {
        lt = "B";
    } else if (fg >= 12) {
        lt = "C";
    } else if (fg >= thr) {
        lt = "D";
    } else {
        lt = "F";
    }
    const p = fg >= thr;
    return [fg, lt, p];
}

const r = prc([15, 12, 18, 9], [2, 3, 4, 1]);
console.log(r[0], r[1], r[2]);
