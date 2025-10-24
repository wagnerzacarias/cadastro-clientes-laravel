// Simple helper to fetch address from ViaCEP and fill inputs
function initViaCep(options) {
  const cepField = document.getElementById(options.cepFieldId);
  if (!cepField) return;

  cepField.addEventListener('blur', function () {
    const cep = cepField.value.replace(/\D/g,'');
    if (cep.length !== 8) return;

    const url = `https://viacep.com.br/ws/${cep}/json/`;
    fetch(url)
      .then(response => response.json())
      .then(data => {
        if (data && !data.erro) {
          if (options.streetFieldId) {
            const f = document.getElementById(options.streetFieldId);
            if (f) f.value = data.logradouro || '';
          }
          if (options.neighborhoodFieldId) {
            const f = document.getElementById(options.neighborhoodFieldId);
            if (f) f.value = data.bairro || '';
          }
          if (options.cityFieldId) {
            const f = document.getElementById(options.cityFieldId);
            if (f) f.value = data.localidade || '';
          }
          if (options.stateFieldId) {
            const f = document.getElementById(options.stateFieldId);
            if (f) f.value = data.uf || '';
          }
        } else {
          console.warn('CEP não encontrado no ViaCEP');
        }
      })
      .catch(err => {
        console.error('Erro buscando ViaCEP', err);
      });
  });
}

window.initViaCep = initViaCep;
