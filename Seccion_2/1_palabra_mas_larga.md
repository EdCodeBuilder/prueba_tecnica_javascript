## 1) Palabra más larga

Regresa la primera palabra más larga encontrada.

```javascript
function longestWord(text) {
  if (typeof text !== 'string') return '';
  const words = text
    .split(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9]+/) // Separa el texto teneiendo en cuenta la expresion regular
    .filter(Boolean); // Elimina todos los elementos que sean cadenas de texto vacias
  let longest = '';
  for (const word of words) {
    if (word.length > longest.length) longest = word; // Repasa el array words e identifica la palabra mas larga
  }
  return longest;
}

// Ejemplos
// longestWord('hola mundo!!') => 'mundo'
// longestWord('uno dos trescientos') => 'trescientos'
```


