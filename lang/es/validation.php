<?php

return [
    // Mensajes de cada regla
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser un texto.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'decimal' => 'El campo :attribute debe tener :decimal decimales.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'unique' => 'El valor del campo :attribute ya está en uso.',
    'exists' => 'El valor elegido en :attribute no es válido.',
    'in' => 'El valor elegido en :attribute no es válido.',
    'confirmed' => 'La confirmación del campo :attribute no coincide.',
    'image' => 'El campo :attribute debe ser una imagen.',
    'mimes' => 'El campo :attribute debe ser un archivo de tipo: :values.',
    'size' => [
        'numeric' => 'El campo :attribute debe ser :size.',
        'string' => 'El campo :attribute debe tener :size caracteres.',
        'file' => 'El campo :attribute debe pesar :size KB.',
        'array' => 'El campo :attribute debe tener :size elementos.',
    ],
    'min' => [
        'numeric' => 'El campo :attribute debe ser como mínimo :min.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        'file' => 'El campo :attribute debe pesar al menos :min KB.',
        'array' => 'El campo :attribute debe tener al menos :min elementos.',
    ],
    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
        'file' => 'El campo :attribute no puede pesar más de :max KB.',
        'array' => 'El campo :attribute no puede tener más de :max elementos.',
    ],

    // Nombre que se muestra de cada campo
    'attributes' => [
        'nombre_marca' => 'nombre comercial',
        'nif' => 'CIF/NIF',
        'descripcion_marca' => 'descripción de la marca',
        'gastos_envio' => 'gastos de envío',
    ],
];
