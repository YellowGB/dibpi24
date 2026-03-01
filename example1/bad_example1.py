def calc(a, b, c):
    r = b / 12 / 100
    n = c * 12
    x = (1 + r) ** n
    res = a * (r * x) / (x - 1)
    t = res * n
    d = t - a
    return res, t, d


vals = calc(200000, 3.5, 25)
print(vals[0])
print(vals[1])
print(vals[2])
