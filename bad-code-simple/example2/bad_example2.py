def prc(sg, wg):
    tw = 0
    ts = 0
    for i in range(len(sg)):
        ts += sg[i] * wg[i]
        tw += wg[i]
    fg = ts / tw
    thr = 10
    lt = ""
    if fg >= 16:
        lt = "A"
    elif fg >= 14:
        lt = "B"
    elif fg >= 12:
        lt = "C"
    elif fg >= thr:
        lt = "D"
    else:
        lt = "F"
    p = fg >= thr
    return fg, lt, p


r = prc([15, 12, 18, 9], [2, 3, 4, 1])
print(r[0], r[1], r[2])
