<?php

namespace App\Livewire\Admin;

use App\Models\Slide;
use Livewire\Component;
use Livewire\WithFileUploads;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class Slides extends Component
{
    use WithFileUploads;
    use LivewireAlert;

    public $title, $description, $image, $sort_order, $is_active = true;
    public $editingSlideId = null;
    public $existingImage = null;

    protected function rules()
    {
        return [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => $this->editingSlideId ? 'nullable|image|max:5120' : 'required|image|max:5120',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ];
    }

    public function resetForm()
    {
        $this->title = null;
        $this->description = null;
        $this->image = null;
        $this->sort_order = 0;
        $this->is_active = true;
        $this->editingSlideId = null;
        $this->existingImage = null;
    }

    public function saveSlide()
    {
        $this->validate();

        $slideData = [
            'title' => $this->title,
            'description' => $this->description,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $slideData['image_path'] = $this->image->store('slides', 'public');
        }

        if ($this->editingSlideId) {
            $slide = Slide::findOrFail($this->editingSlideId);
            $slide->update($slideData);
            $this->alert('success', 'Slide updated successfully');
        } else {
            Slide::create($slideData);
            $this->alert('success', 'Slide created successfully');
        }

        $this->resetForm();
    }

    public function editSlide($slideId)
    {
        $slide = Slide::findOrFail($slideId);
        $this->editingSlideId = $slide->id;
        $this->title = $slide->title;
        $this->description = $slide->description;
        $this->sort_order = $slide->sort_order;
        $this->is_active = $slide->is_active;
        $this->existingImage = $slide->image_path;
        $this->image = null;
    }

    public function deleteSlide($slideId)
    {
        $slide = Slide::findOrFail($slideId);
        $slide->delete();
        $this->alert('success', 'Slide deleted successfully');
    }

    public function render()
    {
        $slides = Slide::orderBy('sort_order')->orderBy('id')->get();
        return view('livewire.admin.slides', compact('slides'))->extends('layouts.admin');
    }
}
