describe('Pengujian Sistem Antrean MPP', () => {

  it('Berhasil membuka halaman aplikasi MPP', () => {
    cy.visit('http://localhost:8080/subdisplay');

    cy.get('body').should('be.visible');
  });

});