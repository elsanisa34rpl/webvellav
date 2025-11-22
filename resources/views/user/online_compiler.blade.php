@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <h2>Online Compiler - HTML, CSS, JavaScript</h2>
        <div class="row">
            <div class="col-md-4">
                <h5>HTML</h5>
                <textarea id="htmlCode" class="form-control" rows="10" placeholder="Write HTML here..."></textarea>
            </div>
            <div class="col-md-4">
                <h5>CSS</h5>
                <textarea id="cssCode" class="form-control" rows="10" placeholder="Write CSS here..."></textarea>
            </div>
            <div class="col-md-4">
                <h5>JavaScript</h5>
                <textarea id="jsCode" class="form-control" rows="10" placeholder="Write JavaScript here..."></textarea>
            </div>
        </div>
        <div class="mt-4">
            <h5>Live Preview</h5>
            <iframe id="preview" class="w-100" style="height: 400px; border: 1px solid #ccc;"></iframe>
        </div>
    </div>

    <script>
        const htmlCode = document.getElementById('htmlCode');
        const cssCode = document.getElementById('cssCode');
        const jsCode = document.getElementById('jsCode');
        const preview = document.getElementById('preview');

        function updatePreview() {
            const html = htmlCode.value;
            const css = '<style>' + cssCode.value + '</style>';
            const js = '<script>' + jsCode.value + '<\/script>';
            const previewContent = html + css + js;
            const previewDoc = preview.contentDocument || preview.contentWindow.document;
            previewDoc.open();
            previewDoc.write(previewContent);
            previewDoc.close();
        }

        htmlCode.addEventListener('input', updatePreview);
        cssCode.addEventListener('input', updatePreview);
        jsCode.addEventListener('input', updatePreview);

        // Initialize preview
        updatePreview();
    </script>
@endsection
