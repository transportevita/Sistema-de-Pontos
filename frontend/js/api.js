/**
 * Arquivo JavaScript para integração com as APIs do backend
 * Sistema de Controle de Ponto
 */

// Configuração base da API
const API_BASE_URL = 'backend/';

// Classe para gerenciar as chamadas da API
class ApiManager {
    constructor() {
        this.baseUrl = API_BASE_URL;
    }

    // Método genérico para fazer requisições
    async makeRequest(endpoint, method = 'GET', data = null) {
        const url = `${this.baseUrl}${endpoint}`;
        
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            }
        };

        if (data && method !== 'GET') {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(url, options);
            const result = await response.json();
            
            if (!response.ok) {
                throw new Error(result.error || 'Erro na requisição');
            }
            
            return result;
        } catch (error) {
            console.error('Erro na API:', error);
            throw error;
        }
    }

    // Métodos para Funcionários
    async getFuncionarios() {
        return await this.makeRequest('funcionarios.php');
    }

    async createFuncionario(data) {
        return await this.makeRequest('funcionarios.php', 'POST', data);
    }

    async updateFuncionario(data) {
        return await this.makeRequest('funcionarios.php', 'PUT', data);
    }

    async deleteFuncionario(id) {
        return await this.makeRequest('funcionarios.php', 'DELETE', { id });
    }

    // Métodos para Cadastro de Horas
    async getCadastroHoras() {
        return await this.makeRequest('cadastro_horas.php');
    }

    async createCadastroHoras(data) {
        return await this.makeRequest('cadastro_horas.php', 'POST', data);
    }

    async updateCadastroHoras(data) {
        return await this.makeRequest('cadastro_horas.php', 'PUT', data);
    }

    async deleteCadastroHoras(id) {
        return await this.makeRequest('cadastro_horas.php', 'DELETE', { id });
    }

    // Métodos para Extras Compensatórias
    async getExtrasCompensatorias() {
        return await this.makeRequest('extras_compensatorias.php');
    }

    async createExtrasCompensatorias(data) {
        return await this.makeRequest('extras_compensatorias.php', 'POST', data);
    }

    async updateExtrasCompensatorias(data) {
        return await this.makeRequest('extras_compensatorias.php', 'PUT', data);
    }

    async deleteExtrasCompensatorias(id) {
        return await this.makeRequest('extras_compensatorias.php', 'DELETE', { id });
    }

    // Métodos para Justificativas
    async getJustificativas() {
        return await this.makeRequest('justificativas.php');
    }

    async createJustificativa(data) {
        return await this.makeRequest('justificativas.php', 'POST', data);
    }

    async updateJustificativa(data) {
        return await this.makeRequest('justificativas.php', 'PUT', data);
    }

    async deleteJustificativa(id) {
        return await this.makeRequest('justificativas.php', 'DELETE', { id });
    }

    // Métodos para A Pagar
    async getAPagar() {
        return await this.makeRequest('a_pagar.php');
    }

    async createAPagar(data) {
        return await this.makeRequest('a_pagar.php', 'POST', data);
    }

    async updateAPagar(data) {
        return await this.makeRequest('a_pagar.php', 'PUT', data);
    }

    async deleteAPagar(id) {
        return await this.makeRequest('a_pagar.php', 'DELETE', { id });
    }

    // Métodos para Folga Compensatória
    async getFolgaCompensatoria() {
        return await this.makeRequest('folga_compensatoria.php');
    }

    async createFolgaCompensatoria(data) {
        return await this.makeRequest('folga_compensatoria.php', 'POST', data);
    }

    async updateFolgaCompensatoria(data) {
        return await this.makeRequest('folga_compensatoria.php', 'PUT', data);
    }

    async deleteFolgaCompensatoria(id) {
        return await this.makeRequest('folga_compensatoria.php', 'DELETE', { id });
    }

    // Métodos para Folga Solicitada
    async getFolgaSolicitada() {
        return await this.makeRequest('folga_solicitada.php');
    }

    async createFolgaSolicitada(data) {
        return await this.makeRequest('folga_solicitada.php', 'POST', data);
    }

    async updateFolgaSolicitada(data) {
        return await this.makeRequest('folga_solicitada.php', 'PUT', data);
    }

    async deleteFolgaSolicitada(id) {
        return await this.makeRequest('folga_solicitada.php', 'DELETE', { id });
    }

    // Métodos para Registros de Faltas
    async getRegistrosFaltas() {
        return await this.makeRequest('registros_faltas.php');
    }

    async createRegistroFalta(data) {
        return await this.makeRequest('registros_faltas.php', 'POST', data);
    }

    async updateRegistroFalta(data) {
        return await this.makeRequest('registros_faltas.php', 'PUT', data);
    }

    async deleteRegistroFalta(id) {
        return await this.makeRequest('registros_faltas.php', 'DELETE', { id });
    }
}

// Instância global da API
const api = new ApiManager();

// Funções utilitárias
function showMessage(message, type = 'success') {
    // Criar elemento de mensagem
    const messageDiv = document.createElement('div');
    messageDiv.className = `alert alert-${type} alert-dismissible fade show`;
    messageDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    // Adicionar ao topo da página
    const container = document.querySelector('.content') || document.body;
    container.insertBefore(messageDiv, container.firstChild);

    // Remover automaticamente após 5 segundos
    setTimeout(() => {
        if (messageDiv.parentNode) {
            messageDiv.remove();
        }
    }, 5000);
}

function showError(error) {
    const message = error.message || 'Erro desconhecido';
    showMessage(message, 'danger');
}

function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('pt-BR');
}

function formatTime(timeString) {
    if (!timeString) return '';
    return timeString.substring(0, 5); // Remove segundos
}

function formatDateTime(dateTimeString) {
    if (!dateTimeString) return '';
    const date = new Date(dateTimeString);
    return date.toLocaleString('pt-BR');
}

// Função para validar CPF
function validateCPF(cpf) {
    cpf = cpf.replace(/[^\d]+/g, '');
    if (cpf.length !== 11 || !!cpf.match(/(\d)\1{10}/)) return false;
    
    cpf = cpf.split('').map(el => +el);
    const rest = (count) => (cpf.slice(0, count-12)
        .reduce((soma, el, index) => (soma + el * (count-index)), 0) * 10) % 11 % 10;
    
    return rest(10) === cpf[9] && rest(11) === cpf[10];
}

// Função para formatar CPF
function formatCPF(cpf) {
    cpf = cpf.replace(/\D/g, '');
    cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
    cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
    cpf = cpf.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    return cpf;
}

// Função para validar formulários
function validateForm(formData, requiredFields) {
    const errors = [];
    
    requiredFields.forEach(field => {
        if (!formData[field] || formData[field].trim() === '') {
            errors.push(`O campo ${field} é obrigatório`);
        }
    });
    
    // Validações específicas
    if (formData.cpf && !validateCPF(formData.cpf)) {
        errors.push('CPF inválido');
    }
    
    if (formData.email && !isValidEmail(formData.email)) {
        errors.push('Email inválido');
    }
    
    return errors;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Função para limpar formulários
function clearForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.reset();
    }
}

// Função para popular select com funcionários
async function populateFuncionariosSelect(selectId) {
    try {
        const response = await api.getFuncionarios();
        const select = document.getElementById(selectId);
        
        if (select && response.success) {
            select.innerHTML = '<option value="">Selecione um funcionário</option>';
            
            response.data.forEach(funcionario => {
                const option = document.createElement('option');
                option.value = funcionario.matricula;
                option.textContent = `${funcionario.nome} (${funcionario.matricula})`;
                option.dataset.nome = funcionario.nome;
                select.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Erro ao carregar funcionários:', error);
    }
}

// Event listener para quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar componentes se necessário
    console.log('API Manager inicializado');
    
    // Adicionar event listeners para formulários se existirem
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            // Lógica de submissão será implementada em cada página específica
        });
    });
});

// Exportar para uso global
window.api = api;
window.showMessage = showMessage;
window.showError = showError;
window.formatDate = formatDate;
window.formatTime = formatTime;
window.formatDateTime = formatDateTime;
window.validateCPF = validateCPF;
window.formatCPF = formatCPF;
window.validateForm = validateForm;
window.clearForm = clearForm;
window.populateFuncionariosSelect = populateFuncionariosSelect;

