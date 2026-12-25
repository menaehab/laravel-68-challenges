<?php

return [
    'status' => \App\Filters\WorkOrderStatusFilter::class,
    'mechanic_id' => \App\Filters\WorkOrderMechanicFilter::class,
    'priority' => \App\Filters\WorkOrderPriorityFilter::class,
    'bike_model' => \App\Filters\WorkOrderBikeModelFilter::class,
];
