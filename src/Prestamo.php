<?php

class Prestamo
{
    // Atributos privados
    private float $monto;
    private float $tasaInteres;
    private int $plazo;

    // Constructor
    public function __construct(
    float $monto,
    float $tasaInteres,
    int $plazo
) {
    if (!is_finite($monto) || $monto <= 0) {
        throw new InvalidArgumentException(
            'El monto debe ser mayor que cero.'
        );
    }

    if (!is_finite($tasaInteres) ||
        $tasaInteres < 0 || $tasaInteres > 100) {
        throw new InvalidArgumentException(
            'La tasa de interés debe estar entre 0 y 100 %.'
        );
    }

    if ($plazo <= 0) {
        throw new InvalidArgumentException(
            'El plazo debe ser mayor que cero.'
        );
    }

    $this->monto = $monto;
    $this->tasaInteres = $tasaInteres;
    $this->plazo = $plazo;
}

    // Calcular el interés simple
    public function calcularInteres(): float
    {
        return $this->monto *
               ($this->tasaInteres / 100) *
               ($this->plazo / 12);
    }

    // Calcular el total a pagar
    public function calcularTotalPagar(): float
    {
        return $this->monto + $this->calcularInteres();
    }

    // Calcular la cuota mensual
    public function calcularCuotaMensual(): float
    {
        return $this->calcularTotalPagar() / $this->plazo;
    }

    // Obtener el resumen del préstamo
    public function obtenerResumen(): array
    {
        return [
            'monto' => $this->monto,
            'interes' => $this->calcularInteres(),
            'total' => $this->calcularTotalPagar(),
            'cuota' => $this->calcularCuotaMensual()
        ];
    }
}