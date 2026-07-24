<?php
/* @var $this ReservaController */
/* @var $model Reserva */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
    'id'=>'reserva-form',
    'enableAjaxValidation'=>false,
    'htmlOptions'=>array(
        'autocomplete'=>'off'
    ),
)); ?>

    <?php echo $form->errorSummary($model, 'Por favor, corrija os seguintes erros:', null, array('class'=>'error-summary')); ?>

    <p class="note">
        Campos com <span class="required">*</span> são obrigatórios.
    </p>

    <div class="row">
        <?php echo $form->labelEx($model,'sala_id'); ?>
        <?php echo $form->dropDownList(
            $model,
            'sala_id',
            CHtml::listData(
                Sala::model()->findAll(array('order'=>'nome ASC')),
                'id',
                'nome'
            ),
            array(
                'prompt'=>'-- Selecione uma sala --',
                'class'=>'form-control'
            )
        ); ?>
        <?php echo $form->error($model,'sala_id'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model,'titulo'); ?>
        <?php echo $form->textField(
            $model,
            'titulo',
            array(
                'size'=>60,
                'maxlength'=>150,
                'class'=>'form-control'
            )
        ); ?>
        <?php echo $form->error($model,'titulo'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model,'responsavel'); ?>
        <?php echo $form->textField(
            $model,
            'responsavel',
            array(
                'size'=>60,
                'maxlength'=>100,
                'class'=>'form-control'
            )
        ); ?>
        <?php echo $form->error($model,'responsavel'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model,'inicio'); ?>
        <div style="display:flex; gap:10px;">
            <?php echo CHtml::tag(
                'input',
                array(
                    'type'=>'date',
                    'id'=>'Reserva_inicio_data',
                    'name'=>'Reserva[inicio_data]',
                    'class'=>'form-control',
                    'style'=>'flex:1',
                    'value'=>$model->inicio_data
                ),
                '',
                true
            ); ?>

            <?php echo CHtml::tag(
                'input',
                array(
                    'type'=>'time',
                    'id'=>'Reserva_inicio_hora',
                    'name'=>'Reserva[inicio_hora]',
                    'class'=>'form-control',
                    'style'=>'flex:1',
                    'value'=>$model->inicio_hora
                ),
                '',
                true
            ); ?>
        </div>
        <?php echo $form->hiddenField($model,'inicio'); ?>
        <?php echo $form->error($model,'inicio'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model,'fim'); ?>
        <div style="display:flex; gap:10px;">
            <?php echo CHtml::tag(
                'input',
                array(
                    'type'=>'date',
                    'id'=>'Reserva_fim_data',
                    'name'=>'Reserva[fim_data]',
                    'class'=>'form-control',
                    'style'=>'flex:1',
                    'value'=>$model->fim_data
                ),
                '',
                true
            ); ?>

            <?php echo CHtml::tag(
                'input',
                array(
                    'type'=>'time',
                    'id'=>'Reserva_fim_hora',
                    'name'=>'Reserva[fim_hora]',
                    'class'=>'form-control',
                    'style'=>'flex:1',
                    'value'=>$model->fim_hora
                ),
                '',
                true
            ); ?>

        </div>
        <?php echo $form->hiddenField($model,'fim'); ?>
        <?php echo $form->error($model,'fim'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model,'status'); ?>
        <?php echo $form->dropDownList(
            $model,
            'status',
            array(
                'confirmada'=>'Confirmada',
                'cancelada'=>'Cancelada'
            ),
            array(
                'class'=>'form-control'
            )
        ); ?>

        <?php echo $form->error($model,'status'); ?>
    </div>

    <?php echo $form->hiddenField($model,'criado_em'); ?>

    <div class="row buttons">
        <?php echo CHtml::submitButton(
            $model->isNewRecord ? 'Criar Reserva' : 'Salvar Alterações',
            array(
                'class'=>'btn btn-primary'
            )
        ); ?>
    </div>
<?php $this->endWidget(); ?>
</div>

<script>
function combineDateTime(dateId, timeId, hiddenId)
{
    var dateEl = document.getElementById(dateId);
    var timeEl = document.getElementById(timeId);
    var hiddenEl = document.getElementById(hiddenId);

    if(!dateEl || !timeEl || !hiddenEl){
        console.log('Campo não encontrado:', dateId, timeId, hiddenId);
        return;
    }

    function updateHidden()
    {
        if(dateEl.value && timeEl.value)
        {
            hiddenEl.value = dateEl.value + ' ' + timeEl.value + ':00';
        }
    }

    dateEl.addEventListener('change', updateHidden);
    timeEl.addEventListener('change', updateHidden);

    updateHidden();
}



document.addEventListener('DOMContentLoaded', function(){
    combineDateTime(
        'Reserva_inicio_data',
        'Reserva_inicio_hora',
        'Reserva_inicio'
    );

    combineDateTime(
        'Reserva_fim_data',
        'Reserva_fim_hora',
        'Reserva_fim'
    );
});
</script>
