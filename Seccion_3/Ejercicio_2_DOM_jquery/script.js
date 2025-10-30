// jQuery para eventos; lógica en JS puro
$(function () {
  $('#btnGuardar').on('click', function () {
    const input = document.getElementById('nombre');
    const value = (input?.value || '').toString().toUpperCase();
    const result = document.getElementById('resultado');
    if (result) result.textContent = value;
  });
});