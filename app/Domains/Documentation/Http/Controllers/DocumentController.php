<?php

namespace App\Domains\Documentation\Http\Controllers;

use App\CQRS\CommandBus;
use App\CQRS\QueryBus;
use App\Domains\Documentation\Commands\CreateDocumentationCommand;
use App\Domains\Documentation\Commands\DeleteDocumentationCommand;
use App\Domains\Documentation\Commands\UpdateDocumentationCommand;
use App\Domains\Documentation\Http\Requests\CreateDocumentRequest;
use App\Domains\Documentation\Http\Requests\UpdateDocumentRequest;
use App\Domains\Documentation\Models\Document;
use App\Domains\Documentation\Queries\GetAllDocumentationQuery;
use App\Domains\Documentation\Queries\GetDocumentationByIdQuery;
use App\Http\Controllers\Controller;

class DocumentController extends Controller
{
    protected CommandBus $commandBus;
    protected QueryBus $queryBus;

    public function __construct(CommandBus $commandBus, QueryBus $queryBus)
    {
        $this->commandBus = $commandBus;
        $this->queryBus = $queryBus;
    }

    private function cleanCodeString($data)
    {
        if (is_string($data)) {
            $clean = stripcslashes($data);

            $decoded = json_decode($clean, true);
            if ($decoded) {
                if (is_string($decoded)) {
                    return stripcslashes($decoded);
                }
                return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }

            return $clean;
        }

        return $data;
    }

    public function index()
    {
        $document = $this->queryBus->dispatch(new GetAllDocumentationQuery());
        return view('api_reference.index', compact('document'));
    }

    public function create()
    {
        return view('api_reference.create');
    }

    public function store(CreateDocumentRequest $request)
    {
        $this->commandBus->dispatch(new CreateDocumentationCommand($request->validated()));
        return redirect()->route('documents.index')->with('success', 'Document created successfully!');
    }

    public function show($id)
    {
        $document = $this->queryBus->dispatch(new GetDocumentationByIdQuery($id));

        $document->clean_request = $this->cleanCodeString($document->example_request);
        $document->clean_resource = $this->cleanCodeString($document->example_resource);
        $document->clean_header = $this->cleanCodeString($document->header);

        return view('api_reference.show', compact('document'));
    }

    public function edit($id)
    {
        $document = $this->queryBus->dispatch(new GetDocumentationByIdQuery($id));
        return view('api_reference.edit', compact('document'));
    }

    public function update(UpdateDocumentRequest $request, $id)
    {
        $this->commandBus->dispatch(new UpdateDocumentationCommand($id, $request->validated()));
        return redirect()->route('documents.index')->with('success', 'Document updated successfully!');
    }

    public function destroy($id)
    {
        $this->commandBus->dispatch(new DeleteDocumentationCommand($id));
        return redirect()->route('documents.index')->with('success', 'Document deleted successfully!');
    }

    public function toggleStatus($id)
    {
        $doc = Document::findOrFail($id);
        $doc->status = $doc->status === 'active' ? 'inactive' : 'active';
        $doc->save();

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

}
