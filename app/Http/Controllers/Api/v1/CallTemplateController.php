<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CallTemplateRequest;
use App\Http\Resources\CallTemplateResource;
use App\Services\CallTemplateService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CallTemplateController extends Controller {
  public function __construct(private CallTemplateService $service) {
  }

  public function index() {
    try {
      $companyId = auth()->user()->company_id;
      $cacheKey  = "tenant:{$companyId}:templates";

      $templates = cache()->remember($cacheKey, 600, fn() => $this->service->getAllTemplates());

      return CallTemplateResource::collection($templates);
    } catch (Throwable $e) {
      return response()->json([
        'error'   => 'Unable to fetch templates.',
        'details' => $e->getMessage(),
      ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }

  public function store(CallTemplateRequest $request) {
    try {
      $data     = $request->getDto();
      $template = $this->service->createTemplate($data);
      event(new \App\Events\TemplateUpdated($template, 'created'));

      return new CallTemplateResource($template);
    } catch (ValidationException $e) {
      return response()->json([
        'error'  => 'Validation failed.',
        'errors' => $e->errors(),
      ], Response::HTTP_UNPROCESSABLE_ENTITY);
    } catch (Throwable $e) {
      return response()->json([
        'error'   => 'Unable to create template.',
        'details' => $e->getMessage(),
      ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }

  public function show($id) {
    try {
      $template = $this->service->getTemplate($id);
      $this->authorize('view', $template);

      return new CallTemplateResource($template);
    } catch (ModelNotFoundException $e) {
      return response()->json([
        'error' => 'Template not found.',
      ], Response::HTTP_NOT_FOUND);
    } catch (AuthorizationException $e) {
      return response()->json([
        'error' => 'Unauthorized to view this template.',
      ], Response::HTTP_FORBIDDEN);
    } catch (Throwable $e) {
      return response()->json([
        'error'   => 'Unable to retrieve template.',
        'details' => $e->getMessage(),
      ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }

  public function update(CallTemplateRequest $request, $id) {
    try {
      $template = $this->service->getTemplate($id);
      $this->authorize('update', $template);

      $updated = $this->service->updateTemplate($template, $request->getDto());
      event(new \App\Events\TemplateUpdated($updated, 'updated'));

      return new CallTemplateResource($updated);
    } catch (ModelNotFoundException $e) {
      return response()->json([
        'error' => 'Template not found.',
      ], Response::HTTP_NOT_FOUND);
    } catch (AuthorizationException $e) {
      return response()->json([
        'error' => 'Unauthorized to update this template.',
      ], Response::HTTP_FORBIDDEN);
    } catch (ValidationException $e) {
      return response()->json([
        'error'  => 'Validation failed.',
        'errors' => $e->errors(),
      ], Response::HTTP_UNPROCESSABLE_ENTITY);
    } catch (Throwable $e) {
      return response()->json([
        'error'   => 'Unable to update template.',
        'details' => $e->getMessage(),
      ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }

  public function destroy($id) {
    try {
      $template = $this->service->getTemplate($id);
      $this->authorize('delete', $template);

      $success = $this->service->deleteTemplate($template);
      event(new \App\Events\TemplateUpdated($template, 'deleted'));

      return response()->json(['deleted' => $success], Response::HTTP_OK);
    } catch (ModelNotFoundException $e) {
      return response()->json([
        'error' => 'Template not found.',
      ], Response::HTTP_NOT_FOUND);
    } catch (AuthorizationException $e) {
      return response()->json([
        'error' => 'Unauthorized to delete this template.',
      ], Response::HTTP_FORBIDDEN);
    } catch (Throwable $e) {
      return response()->json([
        'error'   => 'Unable to delete template.',
        'details' => $e->getMessage(),
      ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
  }
}
