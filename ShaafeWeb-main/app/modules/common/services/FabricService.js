angular.module('careclixApp').service('FabricService', function() {
    this.imageForm = {
        file_upload: ""
    };

    this.data = {
        color: "black",
        fillColor: "#FFFFFF",
        lineWidth: 3
    };

    this.rect = function(canvas) {
        var rect = new fabric.Rect({
            left: canvas.getCenter().left,
            top: canvas.getCenter().top,
            fill: this.data.fillColor,
            stroke: this.data.color,
            width: 150,
            height: 150,
            strokeWidth: this.data.lineWidth
        });
        canvas.add(rect);
        canvas.setActiveObject(rect);
        canvas.isDrawingMode = false;

    };
    this.image = function(canvas) {
        var imgElement = document.getElementById('icon');
        var imgInstance = new fabric.Image(imgElement, {
            left: 100,
            top: 100,
            angle: 30,
            opacity: 0.85
        });
        canvas.add(imgInstance);
    };
    this.setImage = function(path, canvas) {
        fabric.Image.fromURL(path, function(img) {
            canvas.add(img.set({left: 100, top: 100, width: 350, height: 350}).scale(0.25));
        });

    };
    this.line = function(canvas)
    {
        var line = new fabric.Line([100, 100, 200, 200], {
            left: canvas.getCenter().left,
            top: canvas.getCenter().top,
            stroke: this.data.color,
            strokeWidth: this.data.lineWidth
        });
        canvas.add(line);
        canvas.setActiveObject(line);
        canvas.isDrawingMode = false;
    };
    this.drawing = function(width, canvas)
    {
        canvas.isDrawingMode = true;
        canvas.freeDrawingBrush.width = width;//this.data.lineWidth;
        canvas.freeDrawingBrush.color = this.data.color;
    };
    this.drawingSize = function(width, canvas)
    {
        canvas.freeDrawingBrush.width = width;//this.data.lineWidth;
    };
    this.circle = function(canvas)
    {
        var circle = new fabric.Circle({
            radius: 40,
            left: canvas.getCenter().left,
            top: canvas.getCenter().top,
            fill: this.data.fillColor,
            opacity: 1,
            stroke: this.data.color,
            strokeWidth: this.data.lineWidth
        });
        canvas.add(circle);
        canvas.isDrawingMode = false;
    };
    this.clear = function(canvas)
    {
        canvas.clear();
    };
    this.eraser = function(canvas)
    {
        canvas.isDrawingMode = true;
        canvas.freeDrawingBrush.width = 20;
        canvas.freeDrawingBrush.color = 'white';
    };
    this.addTextField = function(canvas)
    {
        var fabicText = new fabric.IText('Click to change Text', {
            left: 100,
            top: 100
        });
        canvas.add(fabicText);
        canvas.isDrawingMode = false;
    };
    this.addText = function(text, canvas)
    {
        text = new fabric.Text(text,
            {top: 100,
                fill: this.data.color,
                left: canvas.getCenter().left,
                fontFamily: 'Times New Roman',
                fontSize: 18
            });
        canvas.add(text);
        canvas.isDrawingMode = false;

        
    };
    this.group = function(Elements, setting)
    {
        var group = new fabric.Group(Elements, setting);
        canvas.add(group);
    };
});