## 3) Frecuencia de caracteres

Cuenta letras (unicode básico) ignorando mayúsculas/minúsculas; opcionalmente puede contarse todo carácter.

```javascript
function charFrequency(text, { lettersOnly = true } = {}) {
  if (typeof text !== 'string') return {};
  const freq = Object.create(null);
  const src = text.toLowerCase();
  for (const ch of src) {
    if (lettersOnly && !(/[a-záéíóúüñ]/i.test(ch))) continue;
    freq[ch] = (freq[ch] || 0) + 1;
  }
  const ordered = Object.fromEntries(
    Object.entries(freq).sort((a, b) => b[1] - a[1])
  ); // Funcion  que ordena de mayor a menor frecuencia
  return ordered;
}

// Ejemplo
// charFrequency('Hola, hola!') => { h:2, o:2, l:2, a:2 }
```


