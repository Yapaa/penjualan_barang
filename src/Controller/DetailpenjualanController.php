<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Detailpenjualan Controller
 *
 * @property \App\Model\Table\DetailpenjualanTable $Detailpenjualan
 */
class DetailpenjualanController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Detailpenjualan->find();
        $detailpenjualan = $this->paginate($query);

        $this->set(compact('detailpenjualan'));
    }

    /**
     * View method
     *
     * @param string|null $id Detailpenjualan id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $detailpenjualan = $this->Detailpenjualan->get($id, contain: []);
        $this->set(compact('detailpenjualan'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $detailpenjualan = $this->Detailpenjualan->newEmptyEntity();
        if ($this->request->is('post')) {
            $detailpenjualan = $this->Detailpenjualan->patchEntity($detailpenjualan, $this->request->getData());
            if ($this->Detailpenjualan->save($detailpenjualan)) {
                $this->Flash->success(__('The detailpenjualan has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detailpenjualan could not be saved. Please, try again.'));
        }
        $this->set(compact('detailpenjualan'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Detailpenjualan id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $detailpenjualan = $this->Detailpenjualan->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $detailpenjualan = $this->Detailpenjualan->patchEntity($detailpenjualan, $this->request->getData());
            if ($this->Detailpenjualan->save($detailpenjualan)) {
                $this->Flash->success(__('The detailpenjualan has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detailpenjualan could not be saved. Please, try again.'));
        }
        $this->set(compact('detailpenjualan'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Detailpenjualan id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $detailpenjualan = $this->Detailpenjualan->get($id);
        if ($this->Detailpenjualan->delete($detailpenjualan)) {
            $this->Flash->success(__('The detailpenjualan has been deleted.'));
        } else {
            $this->Flash->error(__('The detailpenjualan could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
