<?php
class m240725_000001_create_tables extends CDbMigration {
    public function up() {
        // Tabela sala - usa helper do Yii (sem problemas)
        $this->createTable('sala', [
            'id' => 'pk',
            'nome' => 'string NOT NULL',
            'capacidade' => 'integer NOT NULL',
        ]);
        
        // Tabela reserva - usa SQL puro para manter tamanhos exatos
        $this->execute('
            CREATE TABLE `reserva` (
                `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                `sala_id` int(11) NOT NULL,
                `titulo` varchar(150) NOT NULL,
                `responsavel` varchar(100) NOT NULL,
                `inicio` datetime NOT NULL,
                `fim` datetime NOT NULL,
                `status` ENUM(\'confirmada\', \'cancelada\') NOT NULL DEFAULT \'confirmada\',
                `criado_em` datetime NOT NULL,
                CONSTRAINT `fk_reserva_sala` FOREIGN KEY (`sala_id`) REFERENCES `sala`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
            )
        ');
    }
    
    public function down() {
        $this->dropTable('reserva');
        $this->dropTable('sala');
    }
}