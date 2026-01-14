<?php

namespace BanzeiroLogs;

use IcoaraciDB\Banco;
use IaraSecurity\Escudo;

/**
 * 🌊 SCORPION: Lib BanzeiroLogs - O rastro das águas.
 * ⚓ ICOARACI: Registra toda e qualquer atividade relevante no ecossistema.
 * --------------------------------------------------------------------------
 */
class Registrador
{
    /**
     * 📝 JAPURA: Grava um novo evento na tabela scorp_logs.
     * * @param string $acao Nome curto da ação (ex: 'LOGIN', 'DELETE_USER')
     * @param string|array $descricao Detalhes do que ocorreu
     * @param string|null $projeto Identificador do projeto (opcional)
     * @return bool
     */
    public static function gravar(string $acao, $descricao = '', $projeto = null): bool
    {
        try {
            // Obtém a instância de conexão do IcoaraciDB
            $db = Banco::obterConexao();

            // Se a descrição for um array, converte para JSON para persistência
            if (is_array($descricao)) {
                $descricao = json_encode($descricao, JSON_UNESCAPED_UNICODE);
            }

            // Sanitização via IaraSecurity (Escudo) para evitar XSS nos logs
            if (class_exists('\\IaraSecurity\\Escudo')) {
                $acao = Escudo::filtrar($acao);
                $descricao = Escudo::filtrar($descricao);
            }

            // Tenta capturar o usuário da sessão
            $usuario_id = $_SESSION['usuario_id'] ?? 0;

            // Metadados automáticos
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Terminal/CLI';
            $slug = $projeto ?? ($_GET['url'] ?? 'sistema-base');

            $sql = "INSERT INTO scorp_logs 
                    (usuario_id, projeto_slug, acao, descricao, ip_origem, user_agent, criado_em) 
                    VALUES (:user, :proj, :acao, :desc, :ip, :ua, NOW())";

            $comando = $db->prepare($sql);
            
            return $comando->execute([
                'user' => $usuario_id,
                'proj' => $slug,
                'acao' => $acao,
                'desc' => $descricao,
                'ip'   => $ip,
                'ua'   => $ua
            ]);

        } catch (\Exception $e) {
            // Fallback: Se o banco falhar, o Banzeiro usa o log do sistema para não perder o rastro
            error_log("🌊 Erro no BanzeiroLogs: " . $e->getMessage());
            return false;
        }
    }
}
