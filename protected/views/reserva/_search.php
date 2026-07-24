<div class="wide form" id="reserva-search-form">
	<?php $form=$this->beginWidget('CActiveForm', array(
		'action'=>Yii::app()->createUrl($this->route),
		'method'=>'get',
	)); ?>

		<div class="row">
			<?php echo $form->label($model,'sala_id'); ?>
			<?php echo $form->dropDownList($model, 'sala_id', CHtml::listData(Sala::model()->findAll(), 'id', 'nome'), array('prompt' => 'Todas as Salas')); ?>
		</div>

		<div class="row">
			<?php echo $form->label($model,'data_inicio_filtro'); ?>
			<?php echo $form->textField($model,'data_inicio_filtro', array('type'=>'date')); ?>
		</div>

		<div class="row">
			<?php echo $form->label($model,'data_fim_filtro'); ?>
			<?php echo $form->textField($model,'data_fim_filtro', array('type'=>'date')); ?>
		</div>

		<div class="row buttons">
			<?php echo CHtml::submitButton('Buscar'); ?>
		</div>

	<?php $this->endWidget(); ?>
</div>