<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function submit (ContactRequest $req) {
    $contact = new Contact();
    $contact->name = $req->input('name');
    $contact->email = $req->input('email');
    $contact->subject = $req->input('subject');
    $contact->message = $req->input('message');
    $contact->save();
    
    return redirect()->route('home')->with('success','Сообщение было добавлено');
    }

    public function allData () {
        $contact = new Contact;
        return view ('mess', ['data' => $contact->all()]);
    }

    public function showOneMessage ($id) {
        $contact = new Contact;
        return view ('one-message', ['data' => $contact->find($id)]);
    }

    public function updateMessage ($id) {
        $contact = new Contact;
        return view('update-message', ['data' => $contact->find($id)]);
    }

    public function updateMessageSubmit ($id, ContactRequest $req) {
        $contact = Contact::find($id);
        $contact->name = $req->input('name');
        $contact->email = $req->input('email');
        $contact->subject = $req->input('subject');
        $contact->message = $req->input('message');
        $contact->save();
        
        return redirect()->route('one.message', $id)->with('success','Сообщение было изменено успешно!');
    }

    public function delete ($id) {
        Contact::find($id)->delete();
        return redirect()->route('contact.all')->with('success','Сообщение было удалено успешно!');
    }
}
