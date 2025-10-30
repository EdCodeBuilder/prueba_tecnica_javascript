## 4) FizzBuzz extendido (solo positivos)

Imprime 1..100, reemplazando múltiplos de 3 por Fizz, de 5 por Buzz y de ambos por FizzBuzz.

```javascript
function fizzBuzzExtended(limit = 100) {
  const out = [];
  for (let i = 1; i <= limit; i += 1) {
    let v = '';
    if (i % 3 === 0) v += 'Fizz';
    if (i % 5 === 0) v += 'Buzz';
    out.push(v || String(i));
  }
  return out;
}

// console.log(fizzBuzzExtended().join('\n'));
```


