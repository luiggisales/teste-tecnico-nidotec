<?php

class Reserva extends CActiveRecord
{
    public $data_inicio_filtro;
    public $data_fim_filtro;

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
            array('sala_id, titulo, responsavel, inicio, fim', 'required'),
            array('sala_id', 'numerical', 'integerOnly'=>true),
            array('titulo', 'length', 'max'=>150),
            array('responsavel', 'length', 'max'=>100),
            array('status', 'in', 'range'=>array('confirmada', 'cancelada')),
            
            // Validação de datas: início deve ser antes do fim
            array('inicio', 'compare', 'compareAttribute'=>'fim', 'operator'=>'<', 'message'=>'A data/hora de início deve ser anterior ao fim.'),
            
            // REGRA DE NEGÓCIO PRINCIPAL: Validação de sobreposição
            array('sala_id, inicio, fim', 'checkOverlap'),
            
            // Filtros seguros para a busca
            array('data_inicio_filtro, data_fim_filtro', 'safe', 'on'=>'search'),
            array('id, sala_id, titulo, responsavel, inicio, fim, status, criado_em', 'safe', 'on'=>'search'),
        );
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