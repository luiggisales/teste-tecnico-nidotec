<?php
/* @var $this ReservaController */
/* @var $model Reserva */

$this->breadcrumbs=array(
	'Reservas'=>array('index'),
	'Gerenciar',
);

$this->menu=array(
	array('label'=>'Listar Reservas', 'url'=>array('index')),
	array('label'=>'Criar Reserva', 'url'=>array('create')),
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

<h1>Gerenciar Reservas</h1>

<?php echo CHtml::link('Busca Avançada','#',array('class'=>'search-button')); ?>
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
            'header' => 'Sala',
            'filter' => CHtml::listData(Sala::model()->findAll(array('order'=>'nome ASC')), 'id', 'nome'), 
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