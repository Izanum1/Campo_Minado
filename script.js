
const form = document.getElementById('tabuleiro');
const campoAcao = document.getElementById('acao');
const botaoModo = document.getElementById('modo');

let modoBandeira = sessionStorage.getItem('modoBandeira') === '1';

function atualizarModo() {
    botaoModo.setAttribute('aria-pressed', modoBandeira);
    botaoModo.textContent = '🚩 Modo bandeira: ' + (modoBandeira ? 'ligado' : 'desligado');
    campoAcao.value = modoBandeira ? 'bandeira' : 'revelar';
}

botaoModo.addEventListener('click', () => {
    modoBandeira = !modoBandeira;
    sessionStorage.setItem('modoBandeira', modoBandeira ? '1' : '0');
    atualizarModo();
});

// botão direito numa célula = colocar/remover bandeira
form.addEventListener('contextmenu', (e) => {
    const celula = e.target.closest('.celula');
    if (!celula) return;
    e.preventDefault();
    if (celula.disabled) return;
    campoAcao.value = 'bandeira';
    celula.click();
});

atualizarModo();
