<section>
    <header class="p-4 ">
        <h1 class="heading ui header dividing"> Editing {{ $page->title }} page</h1>
    </header>

    <div class="page">

        <button onclick="addSection(this)" class="ui button add_section icon "> <i class="icon plus "></i>Add Section
        </button>

        <div>
        </div>


    </div>

</section>
@include('layouts.editor')
<script>
    let imageTool = {
        class: ImageTool,
        config: {
            field: "editor_image",
            endpoints: {
                byFile: @js(config('app.url')) + '/admin/website/pages/upload-image',
                byUrl: @js(config('app.url')) + '/admin/website/pages/upload-image',
            },
            additionalRequestHeaders: {
                'X-CSRF-TOKEN': $("meta[name='csrf-token']").attr('content')
            }
        }
    };
    var column_tools = {
        header: Header,
        carousel: Carousel,
        image: imageTool
    };

    var tools = {
        header: Header,
        carousel: Carousel,
        layout: {
            class: EditorJSLayout.LayoutBlockTool,
            config: {
                EditorJS,
                tools:column_tools,
                enableLayoutEditing: false,
                enableLayoutSaving: true,
                initialData: {
                    itemContent: {
                        1: {
                            blocks: [],
                        },
                    },
                    layout: {
                        type: "container",
                        id: "",
                        className: "",
                        style: "border: 1px solid #000000; ",
                        children: [{
                            type: "item",
                            id: "",
                            className: "",
                            style: "border: 1px solid #000000; display: inline-block; ",
                            itemContentId: "1",
                        }, ],
                    },
                },
            },
        },
        twoColumns: {
            class: EditorJSLayout.LayoutBlockTool,
            config: {
                tools:column_tools,
                EditorJS,
                enableLayoutEditing: false,
                enableLayoutSaving: false,
                initialData: {
                    itemContent: {
                        1: {
                            blocks: [],
                        },
                        2: {
                            blocks: [],
                        },
                    },
                    layout: {
                        type: "container",
                        id: "",
                        className: "",
                        style: "border: 1px solid #000000; display: flex; justify-content: space-around; padding: 16px; ",
                        children: [{
                                type: "item",
                                id: "",
                                className: "",
                                style: "border: 1px solid #000000; padding: 8px; ",
                                itemContentId: "1",
                            },
                            {
                                type: "item",
                                id: "",
                                className: "",
                                style: "border: 1px solid #000000; padding: 8px; ",
                                itemContentId: "2",
                            },
                        ],
                    },
                },
            },
            shortcut: "CMD+2",
            toolbox: {
                icon: `
              <svg xmlns='http://www.w3.org/2000/svg' width="16" height="16" viewBox='0 0 512 512'>
                <rect x='128' y='128' width='336' height='336' rx='57' ry='57' fill='none' stroke='currentColor' stroke-linejoin='round' stroke-width='32'/>
                <path d='M383.5 128l.5-24a56.16 56.16 0 00-56-56H112a64.19 64.19 0 00-64 64v216a56.16 56.16 0 0056 56h24' fill='none' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round' stroke-width='32'/>
              </svg>
            `,
                title: "2 columns",
            },
        },
        list: EditorjsList,
        style: EditorJSStyle.StyleInlineTool,
        // quote: Quote,
        // warning: Warning,
        // code: CodeTool,
        // inlineCode: InlineCode,
        // link: LinkTool,
        // embed: EmbedTool,
        table: Table,
        image: imageTool,
        dragDrop: DragDrop
        // checklist: Checklist,
        // marker: Marker,
        // delimiter: Delimiter,
        // raw: RawTool
    }
    //add function to render this page's saved sections loaded with the view using  the variable $page->sections
    function renderSection(sectionData) {
        const section = document.createElement('div');
        section.id = sectionData.id;
        section.className = 'editor-section relative';


        // Create the EditorJS instance for the section
        const editor = new EditorJS({
            holderId: section.id,
            placeholder: "Add your content",
            tools: tools,
            data: sectionData.data // Load the saved data into the editor
        });

        // Add save button to the section
        const saveButton = document.createElement('button');
        saveButton.className = 'ui button absolute z-[3] right-4 top-4 blue save_section';
        saveButton.innerHTML = '<i class="icon save"></i>';
        saveButton.onclick = function() {
            editor.save().then((outputData) => {
                saveSectionData(section.id, outputData, @js($page->id));
            }).catch((error) => {
                console.error('Saving failed: ', error);
            });
        };

        section.appendChild(saveButton);

        // Append the section to the page
        document.querySelector('.page')
            .insertBefore(section, document.querySelector('.add_section'));
    }
    // Loop through the sections and render them

    @foreach ($page->sections as $section)
        renderSection({
            id: @js($section['section']),
            data: @js($section['data'])
        });
    @endforeach

    function addSection(button) {
        //add a section to the page before the add button
        const section = document.createElement('div');
        const pageId = @js($page->id);
        const sectionCount = @js(count($page->sections));
        //make section trackable by using a static variable
        if (typeof addSection.counter === 'undefined') {
            addSection.counter = sectionCount == 0 ? 1 : sectionCount + 1;
        } else {
            addSection.counter++;
        }
        section.id = 'section' + addSection.counter + '_' + pageId;
        section.className = 'editor-section relative'
        //add it to the page
        document.querySelector('.page').insertBefore(section, button);

        const editor = new EditorJS({
            holderId: section.id,
            placeholder: "Add your content",
            tools: tools,
        });
        // add save button on the section
        const saveButton = document.createElement('button');
        saveButton.className = 'ui button absolute z-[3] right-4 top-4 blue save_section';
        saveButton.innerHTML = '<i class="icon save"></i>';
        saveButton.onclick = function() {
            // Save the content of the editor
            editor.save().then((outputData) => {
                saveSectionData(section.id, outputData, pageId)
                // Here you can send the outputData to your server
            }).catch((error) => {
                console.error('Saving failed: ', error);
            });
        };
        section.appendChild(saveButton);

    }

    // send data to the server using axios or fetch

    function saveSectionData(sectionId, data, pageId) {
        // use axios to send the data to the server
        axios.post('/admin/ajax/website/pages/save-section', {
                sectionId: sectionId,
                data: data,
                page: pageId
            })
            .then(response => {
                console.log('Section saved successfully:', response.data);
            })
            .catch(error => {
                console.error('Error saving section:', error);
            });
    }

    function saveAllSections(data) {
        // use axios to send the data to the server
        axios.post('/dashboard/website/page/save-all-sections', {
                data: data
            })
            .then(response => {
                console.log('All sections saved successfully:', response.data);
            })
            .catch(error => {
                console.error('Error saving all sections:', error);
            });
    }
</script>
