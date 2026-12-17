<?php

namespace App\Exceptions;

/** Dilempar saat member mencoba check-in dua kali tanpa checkout. */
final class DuplicateCheckinException extends GymException
{
}
