<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Pelanggan Controller
 *
 * @property \App\Model\Table\PelangganTable $Pelanggan
 */
class PelangganController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Pelanggan->find();
        $pelanggan = $this->paginate($query);

        $this->set(compact('pelanggan'));
    }

    /**
     * View method
     *
     * @param string|null $id Pelanggan id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $pelanggan = $this->Pelanggan->get($id, contain: []);
        $this->set(compact('pelanggan'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $pelanggan = $this->Pelanggan->newEmptyEntity();
        if ($this->request->is('post')) {
            $pelanggan = $this->Pelanggan->patchEntity($pelanggan, $this->request->getData());
            if ($this->Pelanggan->save($pelanggan)) {
                $this->Flash->success(__('The pelanggan has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The pelanggan could not be saved. Please, try again.'));
        }
        $this->set(compact('pelanggan'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Pelanggan id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $pelanggan = $this->Pelanggan->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $pelanggan = $this->Pelanggan->patchEntity($pelanggan, $this->request->getData());
            if ($this->Pelanggan->save($pelanggan)) {
                $this->Flash->success(__('The pelanggan has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The pelanggan could not be saved. Please, try again.'));
        }
        $this->set(compact('pelanggan'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Pelanggan id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $pelanggan = $this->Pelanggan->get($id);
        if ($this->Pelanggan->delete($pelanggan)) {
            $this->Flash->success(__('The pelanggan has been deleted.'));
        } else {
            $this->Flash->error(__('The pelanggan could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
