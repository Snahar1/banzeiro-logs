# banzeiro-logs
# 🌊 BanzeiroLogs — O Rastro das Águas

O **BanzeiroLogs** é o módulo de persistência de eventos do **Ecossistema Scorpion**. Ele garante que cada ação relevante no sistema (logins, alterações, acessos) deixe um rastro seguro na base de dados para futuras auditorias.

---

## ✨ Funcionalidades

- **Persistência em DB:** Gravação automática na tabela `scorp_logs`.
- **Segurança Nativa:** Integração com o `IaraSecurity` para sanitizar descrições e ações antes de gravar.
- **Auto-Detecção:** Captura automaticamente o IP do usuário, User Agent e o projeto de origem.
- **Suporte a Objetos:** Converte automaticamente arrays de descrição para JSON.

## 🛠️ Instalação via Docas

Adicione ao seu `docas.json`:
```json
"require": {
    "snahar/banzeiro-logs": "1.0.0"
}
```
---

## 📖 Como Usar

Para registar um evento simples:
```
use BanzeiroLogs\Registrador;

Registrador::gravar('LOGIN', 'Usuário admin acedeu ao sistema');
```
---

Para registar eventos complexos (com arrays):
```
Registrador::gravar('UPDATE_PRODUTO', [
    'id' => 45,
    'alteracao' => 'Preço alterado de 10 para 15'
]);
```
---

##🗄️ Estrutura da Tabela

Este módulo requer a existência da tabela `scorp_logs` gerida pelo IcoaraciDB.

Desenvolvido por Sérgio Nahar 🦂
