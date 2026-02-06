// Funções de Modal
function openModal(modalId) {
    const el = document.getElementById(modalId);
    if (!el) {
        console.error(`[openModal] Elemento #${modalId} não encontrado.`);
        alert('Erro: componente de modal não encontrado.');
        return;
    }
    el.classList.add('active');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
    // Limpar formulário se existir
    const form = document.querySelector(`#${modalId} form`);
    if (form) {
        form.reset();
        // Limpar campos hidden
        const hiddenInputs = form.querySelectorAll('input[type="hidden"]');
        hiddenInputs.forEach(input => input.value = '');
    }
}

// Fechar modal ao clicar fora
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
    }
}

// ===== TURMAS =====
async function saveClass(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    
    try {
        const response = await fetch('api/turmas.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert('Erro: ' + result.message);
        }
    } catch (error) {
        alert('Erro ao salvar turma: ' + error.message);
    }
    
    return false;
}

async function editClass(id) {
    try {
        console.debug('[editClass] Buscando turma', id);
        const response = await fetch(`api/turmas.php?id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const turma = data.data;
            document.getElementById('class_id').value = turma.id;
            document.getElementById('class_name').value = turma.name;
            document.getElementById('class_year').value = turma.year;
            document.getElementById('class_teacher').value = turma.teacher_id || '';
            
            document.querySelector('#modalNovaTurma .modal-title').textContent = 'Editar Turma';
            document.querySelector('#formNovaTurma button[type="submit"]').textContent = 'Salvar';
            
            openModal('modalNovaTurma');
        } else {
            console.warn('[editClass] API retornou falha:', data);
            alert('Não foi possível carregar a turma: ' + (data.message || 'erro desconhecido'));
            // Ainda assim abrimos o modal em modo edição para diagnóstico visual
            document.querySelector('#modalNovaTurma .modal-title').textContent = 'Editar Turma';
            document.querySelector('#formNovaTurma button[type="submit"]').textContent = 'Salvar';
            openModal('modalNovaTurma');
        }
    } catch (error) {
        console.error('[editClass] Erro na requisição:', error);
        alert('Erro ao carregar turma: ' + error.message);
    }
}

async function deleteClass(id) {
    if (!confirm('Tem certeza que deseja excluir esta turma?')) {
        return;
    }
    
    try {
        const response = await fetch(`api/turmas.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert('Erro: ' + result.message);
        }
    } catch (error) {
        alert('Erro ao excluir turma: ' + error.message);
    }
}

// ===== ATIVIDADES =====
async function saveActivity(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    
    // Garantir que campo de pontos esteja habilitado para envio mesmo se readOnly
    const pointsInput = document.getElementById('activity_points');
    if (pointsInput && pointsInput.readOnly) {
        // readOnly ainda envia valor, então não precisamos clonar, apenas seguimos
    }
    
    try {
        const response = await fetch('api/atividades.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert('Erro: ' + result.message);
        }
    } catch (error) {
        alert('Erro ao salvar atividade: ' + error.message);
    }
    
    return false;
}

// Resetar estado do modal para criação (pontos editáveis para todos)
document.addEventListener('click', function(e) {
    if (e.target && e.target.getAttribute('onclick') === "openModal('modalNovaAtividade')") {
        const pointsInput = document.getElementById('activity_points');
        if (pointsInput) {
            pointsInput.readOnly = false;
            pointsInput.removeAttribute('title');
            document.getElementById('activity_id').value = '';
            document.querySelector('#modalNovaAtividade .modal-title').textContent = 'Nova Atividade';
            document.querySelector('#formNovaAtividade button[type="submit"]').textContent = 'Criar';
        }
    }
});

async function editActivity(id) {
    try {
        const response = await fetch(`api/atividades.php?id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const atividade = data.data;
            document.getElementById('activity_id').value = atividade.id;
            document.getElementById('activity_name').value = atividade.name;
            document.getElementById('activity_description').value = atividade.description || '';
            document.getElementById('activity_points').value = atividade.points;
            
            document.querySelector('#modalNovaAtividade .modal-title').textContent = 'Editar Atividade';
            document.querySelector('#formNovaAtividade button[type="submit"]').textContent = 'Salvar';
            
            openModal('modalNovaAtividade');
        }
    } catch (error) {
        alert('Erro ao carregar atividade: ' + error.message);
    }
}

async function deleteActivity(id) {
    if (!confirm('Tem certeza que deseja excluir esta atividade?')) {
        return;
    }
    
    try {
        const response = await fetch(`api/atividades.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert('Erro: ' + result.message);
        }
    } catch (error) {
        alert('Erro ao excluir atividade: ' + error.message);
    }
}

// ===== REGISTROS =====
async function saveRecord(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    
    try {
        const response = await fetch('api/registros.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert('Erro: ' + result.message);
        }
    } catch (error) {
        alert('Erro ao salvar registro: ' + error.message);
    }
    
    return false;
}

async function viewRecord(id) {
    try {
        const response = await fetch(`api/registros.php?id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const record = data.data;
            let html = `
                <div style="padding: 1rem;">
                    <p><strong>Atividade:</strong> ${record.activity_name}</p>
                    <p><strong>Turma:</strong> ${record.class_name} (${record.class_year})</p>
                    <p><strong>Pontos:</strong> ${record.activity_points}</p>
                    <p><strong>Data:</strong> ${new Date(record.completed_at).toLocaleDateString('pt-BR')}</p>
                    <p><strong>Registrado por:</strong> ${record.user_name}</p>
            `;
            
            if (record.image_path) {
                html += `
                    <div style="margin-top: 1rem;">
                        <strong>Imagem:</strong><br>
                        <img src="${record.image_path}" alt="Imagem da atividade" style="max-width: 100%; border-radius: 0.5rem; margin-top: 0.5rem;">
                    </div>
                `;
            }
            
            html += '</div>';
            
            document.getElementById('recordDetails').innerHTML = html;
            openModal('modalVerRegistro');
        }
    } catch (error) {
        alert('Erro ao carregar registro: ' + error.message);
    }
}

async function deleteRecord(id) {
    if (!confirm('Tem certeza que deseja excluir este registro?')) {
        return;
    }
    
    try {
        const response = await fetch(`api/registros.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert('Erro: ' + result.message);
        }
    } catch (error) {
        alert('Erro ao excluir registro: ' + error.message);
    }
}

// ===== USUÁRIOS =====
async function toggleRole(userId, role) {
    try {
        const formData = new FormData();
        formData.append('user_id', userId);
        formData.append('role', role);
        
        const response = await fetch('api/usuarios.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert('Erro: ' + result.message);
        }
    } catch (error) {
        alert('Erro ao alterar permissão: ' + error.message);
    }
}

async function deleteUser(id) {
    if (!confirm('Tem certeza que deseja excluir este usuário? Esta ação não pode ser desfeita.')) {
        return;
    }
    
    try {
        const response = await fetch(`api/usuarios.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert('Erro: ' + result.message);
        }
    } catch (error) {
        alert('Erro ao excluir usuário: ' + error.message);
    }
}

