<?php

class Reserva extends CActiveRecord
{
    public $inicio_data, $inicio_hora, $fim_data, $fim_hora;
    public $data_inicio_filtro, $data_fim_filtro;

    public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'reserva';
    }

    public function rules()
    {
        return array(
            array('sala_id, titulo, responsavel', 'required', 'message' => 'O campo {attribute} é obrigatório.'),
            array('sala_id', 'numerical', 'integerOnly'=>true, 'message' => 'Selecione uma sala válida.'),
            array('titulo', 'length', 'max'=>150, 'message' => 'O título deve ter no máximo 150 caracteres.'),
            array('responsavel', 'length', 'max'=>100, 'message' => 'O nome do responsável deve ter no máximo 100 caracteres.'),
            array('status', 'in', 'range'=>array('confirmada', 'cancelada')),
            
            // Validação de lógica: Início deve ser antes do Fim (agora usa os campos combinados)
            array('inicio', 'compare', 'compareAttribute'=>'fim', 'operator'=>'<', 'message' => 'A data/hora de início deve ser anterior à data/hora de fim.'),
            
            // Regra principal: Sobreposição de horários
            array('sala_id, inicio, fim', 'checkOverlap'),
            
            // Campos virtuais seguros
            array('inicio_data, inicio_hora, fim_data, fim_hora, data_inicio_filtro, data_fim_filtro', 'safe'),
            array('id, sala_id, titulo, responsavel, inicio, fim, status, criado_em', 'safe', 'on'=>'search'),
        );
    }

    // Separa a data e hora do banco para o formulário
    protected function afterFind()
    {
        parent::afterFind();
        if(!empty($this->inicio)) {
            $this->inicio_data = date('Y-m-d', strtotime($this->inicio));
            $this->inicio_hora = date('H:i', strtotime($this->inicio));
        }
        if(!empty($this->fim)) {
            $this->fim_data = date('Y-m-d', strtotime($this->fim));
            $this->fim_hora = date('H:i', strtotime($this->fim));
        }
    }

    // Junta a data e hora do formulário para salvar no banco
    protected function beforeValidate()
    {
        if(parent::beforeValidate())
        {
            if(!empty($this->inicio_data) && !empty($this->inicio_hora)) {
                $this->inicio = $this->inicio_data . ' ' . $this->inicio_hora . ':00';
            }
            if(!empty($this->fim_data) && !empty($this->fim_hora)) {
                $this->fim = $this->fim_data . ' ' . $this->fim_hora . ':00';
            }
            return true;
        }
        return false;
    }

    public function relations()
    {
        return array(
            'sala' => array(self::BELONGS_TO, 'Sala', 'sala_id'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'sala_id' => 'Sala',
            'titulo' => 'Título',
            'responsavel' => 'Responsável',
            'inicio' => 'Início',
            'fim' => 'Fim',
            'status' => 'Status',
            'criado_em' => 'Criado Em',
            'data_inicio_filtro' => 'Data Início (Filtro)',
            'data_fim_filtro' => 'Data Fim (Filtro)',
        );
    }

    public function search()
    {
        $criteria=new CDbCriteria;

        $criteria->compare('id',$this->id);
        $criteria->compare('sala_id',$this->sala_id);
        $criteria->compare('titulo',$this->titulo,true);
        $criteria->compare('responsavel',$this->responsavel,true);
        $criteria->compare('inicio',$this->inicio,true);
        $criteria->compare('fim',$this->fim,true);
        $criteria->compare('status',$this->status,true);
        $criteria->compare('criado_em',$this->criado_em,true);

        // Filtros de período (range)
        if(!empty($this->data_inicio_filtro)) {
            $criteria->compare('inicio', '>= ' . $this->data_inicio_filtro);
        }
        if(!empty($this->data_fim_filtro)) {
            $criteria->compare('fim', '<= ' . $this->data_fim_filtro);
        }

        return new CActiveDataProvider($this, array(
            'criteria'=>$criteria,
        ));
    }

    /**
     * VALIDAÇÃO DE SOBREPOSIÇÃO
     * Duas reservas se sobrepõem quando: inicio < fim_da_outra E fim > inicio_da_outra
     */
    public function checkOverlap($attribute, $params)
    {
        if($this->hasErrors()) return;

        $criteria = new CDbCriteria;
        $criteria->condition = 'sala_id = :sala_id AND status = :status AND inicio < :fim AND fim > :inicio';
        $criteria->params = array(
            ':sala_id' => $this->sala_id,
            ':status'  => 'confirmada', // Reservas canceladas não bloqueiam
            ':fim'     => $this->fim,
            ':inicio'  => $this->inicio,
        );

        // Se for uma edição (update), ignoramos a própria reserva na busca
        if(!$this->isNewRecord) {
            $criteria->addCondition('id != :id');
            $criteria->params[':id'] = $this->id;
        }

        if(Reserva::model()->exists($criteria)) {
            $this->addError('inicio', 'Já existe uma reserva confirmada para esta sala que se sobrepõe a este horário.');
        }
    }
    
    protected function beforeSave()
    {
        if(parent::beforeSave())
        {
            if($this->isNewRecord)
            {
                $this->criado_em = new CDbExpression('NOW()');
            }
            return true;
        }
        else
            return false;
    }
}