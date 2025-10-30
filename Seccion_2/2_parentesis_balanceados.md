## 2) Paréntesis balanceados

Solo considera `(` y `)` para el balance.

```javascript
function areParenthesesBalanced(text) {
  if (typeof text !== 'string') return false;
  let balance = 0;
  for (const ch of text) {
    if (ch === '(') balance += 1;
    else if (ch === ')') {
      balance -= 1;
      if (balance < 0) return false; // cierre sin apertura
    }
  }
  return balance === 0;
}

// Ejemplos
// areParenthesesBalanced('(a + b) * (c)') => true
// areParenthesesBalanced('(()') => false
// areParenthesesBalanced('())(') => false
```


