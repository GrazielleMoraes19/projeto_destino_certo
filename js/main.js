document.addEventListener('DOMContentLoaded', function () {

    // Validação de formulários
    const forms = document.querySelectorAll('form');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            let valido = true;

            // Campos obrigatórios
            form.querySelectorAll('[required]').forEach(function (campo) {
                campo.style.borderColor = '';
                if (!campo.value.trim()) {
                    campo.style.borderColor = '#dc3545';
                    valido = false;
                }
            });

            // Confirmação de senha
            const senha    = form.querySelector('#senha');
            const confirma = form.querySelector('#confirma_senha');
            if (senha && confirma && senha.value !== confirma.value) {
                confirma.style.borderColor = '#dc3545';
                alert('As senhas não coincidem.');
                valido = false;
            }

            if (!valido) {
                e.preventDefault();
                const primeiro = form.querySelector('[style*="dc3545"]');
                if (primeiro) primeiro.focus();
            }
        });
    });

    // Máscara de CPF: 000.000.000-00
    const cpfInput = document.getElementById('cpf');
    if (cpfInput) {
        cpfInput.addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '');
            if (v.length > 3)  v = v.slice(0, 3)  + '.' + v.slice(3);
            if (v.length > 7)  v = v.slice(0, 7)  + '.' + v.slice(7);
            if (v.length > 11) v = v.slice(0, 11) + '-' + v.slice(11);
            this.value = v.slice(0, 14);
        });
    }

    // Máscara de telefone: (00) 00000-0000
    const telInput = document.getElementById('telefone');
    if (telInput) {
        telInput.addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '');
            if (v.length > 0)  v = '(' + v;
            if (v.length > 3)  v = v.slice(0, 3)  + ') ' + v.slice(3);
            if (v.length > 10) v = v.slice(0, 10) + '-'  + v.slice(10);
            this.value = v.slice(0, 16);
        });
    }

    // Preço não pode ser negativo
    const precoInput = document.querySelector('input[name="preco"]');
    if (precoInput) {
        precoInput.addEventListener('change', function () {
            if (parseFloat(this.value) <= 0) this.value = '';
        });
    }

    // Validar data_fim >= data_inicio no cadastro de pacote
    const dataInicio = document.querySelector('input[name="data_inicio"]');
    const dataFim    = document.querySelector('input[name="data_fim"]');
    if (dataInicio && dataFim) {
        dataFim.addEventListener('change', function () {
            if (this.value && dataInicio.value && this.value < dataInicio.value) {
                alert('A data de fim não pode ser anterior à data de início.');
                this.value = '';
            }
        });
    }
});
