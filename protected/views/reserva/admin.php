<?php
/* @var $this ReservaController */
/* @var $model Reserva */

$this->breadcrumbs=array(
	'Reservas'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Reserva', 'url'=>array('index')),
	array('label'=>'Create Reserva', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$('#reserva-grid').yiiGridView('update', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Reservas</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search','#',array('class'=>'search-button')); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search',array(
	'model'=>$model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'reserva-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'id',
        array(
            'name' => 'sala_id',
            'value' => '$data->sala->nome',
        ),
        array(
            'name' => 'inicio',
            'value' => 'date("d/m/Y H:i", strtotime($data->inicio))',
        ),
        array(
            'name' => 'fim',
            'value' => 'date("d/m/Y H:i", strtotime($data->fim))',
        ),
        array(
            'name' => 'status',
            'value' => '$data->status === "confirmada" ? "<span style=\"color:green; font-weight:bold;\">Confirmada</span>" : "<span style=\"color:red; font-weight:bold;\">Cancelada</span>"',
            'type' => 'raw', // Permite renderizar o HTML das cores
        ),
		/*
		'status',
		'criado_em',
		*/
		array(
            'class'=>'CButtonColumn',
            'template'=>'{view}{update}{cancelar}',
            'buttons'=>array(
                'cancelar' => array(
                    'label'=>'Cancelar',
                    'imageUrl'=>false,
                    'options'=>array('style'=>'color:red; font-weight:bold;'),
                    'url'=>'Yii::app()->createUrl("reserva/cancelar", array("id"=>$data->id))',
                    'click'=>'function(){ return confirm("Tem certeza que deseja cancelar esta reserva?"); }',
                    'visible'=>'$data->status === "confirmada"',
                ),
            ),
        ),
	),
)); ?>
