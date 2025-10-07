<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Civix Djibouti API",
 *     version="1.0.0",
 *     description="API for Civix Djibouti mobile application - Access to public services and government news",
 *     @OA\Contact(
 *         email="support@civixdjibouti.dj"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local Development Server"
 * )
 * 
 * @OA\Server(
 *     url="https://api.civixdjibouti.dj",
 *     description="Production Server"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter your bearer token in the format: Bearer {token}"
 * )
 */
abstract class Controller
{
    //
}
