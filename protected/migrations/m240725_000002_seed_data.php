<?php
class m240725_000002_seed_data extends CDbMigration {
    public function up() {
        $this->insert('sala', ['nome' => 'Sala de Reunião A', 'capacidade' => 10]);
        $this->insert('sala', ['nome' => 'Sala de Treinamento B', 'capacidade' => 30]);
        $this->insert('sala', ['nome' => 'Auditório', 'capacidade' => 100]);
        
        $inicio = date('Y-m-d H:i:s', strtotime('+1 day 09:00:00'));
        $fim = date('Y-m-d H:i:s', strtotime('+1 day 11:00:00'));
        
        $this->insert('reserva', [
            'sala_id' => 1,
            'titulo' => 'Reunião de Planejamento',
            'responsavel' => 'João Silva',
            'inicio' => $inicio,
            'fim' => $fim,
            'status' => 'confirmada',
            'criado_em' => date('Y-m-d H:i:s'),
        ]);
    }
    public function down() {
        $this->delete('reserva');
        $this->delete('sala');
    }
}
